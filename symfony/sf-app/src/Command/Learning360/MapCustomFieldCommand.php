<?php

namespace App\Command\Learning360;

use App\Enum\Learning360\CustomFieldEnum;
use App\Mapper\Learning360\CustomFieldMapper;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:l360:display:custom-field',
    description: 'Show CustomField Name => value => ID used by 360Learning'
)]
class MapCustomFieldCommand extends Command
{
    #[Required] public CustomFieldMapper $mapper;

    protected function configure(): void
    {
        $this
            ->addArgument('field', InputArgument::OPTIONAL, 'CustomField (Enum class) value (ex: Campus)')
            ->addOption('all', null, InputOption::VALUE_NONE, 'Show all fields');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $fieldArg = $input->getArgument('field');
        $showAll = $input->getOption('all');

        if ($showAll) {
            foreach (CustomFieldEnum::cases() as $field) {
                $output->writeln(
                    sprintf(
                        '<info>%-40s</info> => %-30s => %s',
                        $field->name,
                        $field->value,
                        $this->mapper->getId($field)
                    )
                );
            }

            return Command::SUCCESS;
        }

        if ($fieldArg === null) {
            $output->writeln('<error>Field name or --all flag required</error>');

            return Command::FAILURE;
        }

        try {
            $field = CustomFieldEnum::from($fieldArg);
            $output->writeln(
                sprintf(
                    '<info>%s</info> => %s => %s',
                    $field->name,
                    $field->value,
                    $this->mapper->getId($field)
                )
            );

            return Command::SUCCESS;
        } catch (\ValueError) {
            $output->writeln("<error>Invalid field : $fieldArg</error>");

            return Command::FAILURE;
        }
    }
}
