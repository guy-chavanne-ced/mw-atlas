<?php

namespace App\Command\ManageMw;

use App\Entity\Cron;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:manageMw:crontabUpdate',
)]
class CrontabCommand extends Command
{
    #[Required] public EntityManagerInterface $entityManager;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        exec('crontab -r');

        foreach ($this->entityManager->getRepository(Cron::class)->findBy(['isActive' => 1]) as $line) {
            exec('crontab -l | { cat; echo "' . $line->getCommand() . '"; } | crontab -');
            $io->writeln("add <comment>" . $line->getCommand() . "</comment>");
        }

        return Command::SUCCESS;
    }
}
