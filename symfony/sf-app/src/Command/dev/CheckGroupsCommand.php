<?php

namespace App\Command\dev;

use App\Command\MwCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use App\Entity\Igor\ClassGroup;

#[AsCommand(
    name: 'app:dev:checkGroups',
    description: 'Check groups of student.',
    hidden: false
)]
class CheckGroupsCommand extends MwCommand
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('-[ Demarrage de la commande ]-');

        $i = 0;
        $groups = $this->entityManager->getRepository(ClassGroup::class)->promoGen000();

        $io->writeln('Groupes : ' . count($groups));

        foreach ($groups as $group) {
            if ($i > 20) {
                continue;
            }

            $io->writeln(
                $group->getActionProduction()->getShortNameIgor() . ' : ' . count($group->getStudents())
            );

            $i++;
        }

        $io->success(
            '-[ Fin de la commande '
            . str_replace('command:', '', $input->getArgument('command')) . ' ]-'
        );


        return Command::SUCCESS;
    }
}
