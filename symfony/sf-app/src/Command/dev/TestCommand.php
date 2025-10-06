<?php

namespace App\Command\dev;

use App\Command\MwCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:dev:test',
    description: 'Creates a new user.',
    hidden: false
)]
class TestCommand extends MwCommand
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $io = new SymfonyStyle($input, $output);
            $io->title('-[ Demarrage de la commande ]-');

            $inBdd = ["CP1", "CP2", "CP3", "CP4"];
            $inHp = ["CP2", "CP3", "CP4", "CP5", "CP6"];

            $bddKeysToDelete = $this->flipIssetDiff($inBdd, $inHp);



            $bddKeysToDelete = ["CP2", "CP5"];

            $bddKeysToDelete = $this->flipIsset($inBdd, $bddKeysToDelete);


            for ($i = 1; $i < 21; $i++) {
                sleep(1);
            }

            $io->success(
                '-[ Fin de la commande ' . str_replace('command:', '', $input->getArgument('command')) . ' ]-'
            );
        } finally {
        }
        // this method must return an integer number with the "exit status code"
        // of the command. You can also use these constants to make code more readable

        // return this if there was no problem running the command
        // (it's equivalent to returning int(0))
        return Command::SUCCESS;

        // or return this if some error happened during the execution
        // (it's equivalent to returning int(1))
        // return Command::FAILURE;

        // or return this to indicate incorrect command usage; e.g. invalid options
        // or missing arguments (it's equivalent to returning int(2))
        // return Command::INVALID
    }


    protected function flipIssetDiff($b, $a)
    {
        $at = array_flip($a);
        $d = array();
        foreach ($b as $i) {
            if (!isset($at[$i])) {
                $d[] = $i;
            }
        }

        return $d;
    }


    protected function flipIsset($b, $a)
    {
        $at = array_flip($a);
        $d = array();
        foreach ($b as $i) {
            if (isset($at[$i])) {
                $d[] = $i;
            }
        }

        return $d;
    }
}
