<?php

namespace App\Command\cron;

use App\Command\MwCommand;
use Exception;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:HpToIgor:Course',
    description: 'Import courses from HP & Sync all from Mw to Igor',
    hidden: false,
)]
class ImportAndSyncCourseCommand extends MwCommand
{
    #[Required] public LoggerInterface $logger;
    private bool $error = false;

    protected function configure(): void
    {
        $this
            ->addOption('days', null, InputOption::VALUE_OPTIONAL)
            ->addOption('offset', null, InputOption::VALUE_OPTIONAL)
            ->addOption('start', null, InputOption::VALUE_OPTIONAL)
            ->addOption('stop', null, InputOption::VALUE_OPTIONAL)
            ->addOption('week', null, InputOption::VALUE_OPTIONAL)
            ->addOption('end', null, InputOption::VALUE_NONE)
            ->addOption('yearName', null, InputOption::VALUE_REQUIRED, 'yearName');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $options = [];
        foreach ($input->getOptions() as $option => $value) {
            if ($option !== 'yearName') {
                if ($value) {
                    $options[] = gettype($value) === 'boolean'
                        ? '--' . $option
                        : '--' . $option . '=' . $value;
                }
            }
        }

        try {
            $this->io->title('-[ Starting Import & Sync Courses ]-');

            $commands = [];
            $commands[] = array_merge(
                ['app:HpToMw:course'],
                array_merge(
                    $options,
                    ['--yearName=' . $input->getOption('yearName')]
                )
            );
            $commands[] = array_merge(['app:MwToIgor:course'], $options);

            $this->lauchCommand($commands);
        } catch (Exception $e) {
            $this->error = true;
        }

        return $this->error ? Command::FAILURE : Command::SUCCESS;
    }
}
