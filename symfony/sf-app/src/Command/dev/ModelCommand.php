<?php

namespace App\Command\dev;

use App\Command\MwCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

// php bin/console app:dev:model-command
// php bin/console doctrine:schema:update --force --complete
#[AsCommand(
    name: 'app:dev:model-command',
    description: 'Create a model command.',
    hidden: false,
    // aliases: ['app:alias-model']
)]
class ModelCommand extends MwCommand
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // ini_set('memory_limit', -1);

        $io = new SymfonyStyle($input, $output);
        $io->title('-[ Demarrage de la commande ]-');

        //If Argument
        // $name = $input->getArgument('name');

        return Command::SUCCESS;

        // this method must return an integer number with the "exit status code"
        // of the command. You can also use these constants to make code more readable

        // return this if there was no problem running the command
        // (it's equivalent to returning int(0))
        //return Command::SUCCESS;

        // or return this if some error happened during the execution
        // (it's equivalent to returning int(1))
        // return Command::FAILURE;

        // or return this to indicate incorrect command usage; e.g. invalid options
        // or missing arguments (it's equivalent to returning int(2))
        // return Command::INVALID
    }
}
