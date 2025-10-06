<?php

namespace App\Command\cron;

use App\Command\MwCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:l360:import:all', description: 'Import groups and users from 360Learning', hidden: false)]
class ImportAllFromLearning360Command extends MwCommand
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('-[ Importing data from 360Learning ]-');

        $commands = [
            ['app:l360:import:groups'],
            ['app:l360:import:users'],
        ];

        $this->lauchCommand($commands);

        return Command::SUCCESS;
    }
}
