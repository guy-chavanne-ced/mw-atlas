<?php

namespace App\Command\cron;

use App\Command\MwCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:l360:export:all',
    description: 'Export groups, students and teachers to 360Learning',
)]
class ExportAllToLearning360Command extends MwCommand
{
    protected function configure(): void
    {
        $this->addOption('yearName', null, InputOption::VALUE_REQUIRED, 'yearName');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $yearName = $input->getOption('yearName');
        if (!$yearName) {
            $this->io->error('--yearName is empty');

            return Command::FAILURE;
        }

        $this->io->title('-[ Exporting data to 360Learning ]-');

        $commands = [
            ['app:l360:export:groups'],
            ['app:l360:export:student', "--yearName=$yearName"],
            ['app:l360:export:teacher', "--yearName=$yearName"],
        ];

        $this->lauchCommand($commands);

        return Command::SUCCESS;
    }
}
