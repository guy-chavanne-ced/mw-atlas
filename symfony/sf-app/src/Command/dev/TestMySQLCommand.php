<?php

namespace App\Command\dev;

use App\Command\MwCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:dev:test-mysql',
    description: 'test mysql.',
    hidden: false
)]
class TestMySQLCommand extends MwCommand
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('-[ Demarrage de la commande de test ]-');


        return Command::SUCCESS;
    }
}
