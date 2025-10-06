<?php

namespace App\Command\Csv;

use App\Command\MwCommand;
use App\Csv\Builder\CsvBuilder;
use App\Csv\CsvFactory;
use App\Enum\CsvTypeEnum;
use League\Flysystem\FilesystemOperator;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:csv:generate',
    description: 'Generate csv file',
    hidden: false,
)]
class GenerateCsvCommand extends MwCommand
{
    private FilesystemOperator $localCsv;

    #[Required] public CsvFactory $csvFactory;
    #[Required] public CsvBuilder $csvBuilder;

    #[Required]
    public function setLocalCsv(
        #[Autowire(service: 'local.csv')]
        FilesystemOperator $localCsv
    ): void {
        $this->localCsv = $localCsv;
    }

    protected function configure(): void
    {
        $this
            ->addArgument('csvType', InputArgument::REQUIRED, 'csv type')
            ->addOption(
                'parameters',
                'p',
                InputOption::VALUE_OPTIONAL | InputOption::VALUE_IS_ARRAY,
                'parameters array : key=value (optional)'
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $csvType = CsvTypeEnum::from($input->getArgument('csvType'));

        try {
            $parameters = $this->getParameters($input->getOption('parameters'));
        } catch (\Throwable $e) {
            echo $e->getMessage();

            return Command::FAILURE;
        }

        $csv = $this->csvFactory->create($csvType);
        $csvContent = $this->csvBuilder->build($csv, $parameters);
        $this->localCsv->write($csv->getFilename(), $csvContent);

        return Command::SUCCESS;
    }

    private function getParameters(array $options): array
    {
        $parameters = [];

        foreach ($options as $pair) {
            if (false !== \strpos($pair, '=')) {
                [$key, $value] = \explode('=', $pair, 2);

                if (empty($key)) {
                    throw new \InvalidArgumentException('The parameter key must not be empty (key=value).');
                }

                $parameters[$key] = $value;
            } else {
                throw new \InvalidArgumentException('The parameter must be in key=value format.');
            }
        }

        return $parameters;
    }
}
