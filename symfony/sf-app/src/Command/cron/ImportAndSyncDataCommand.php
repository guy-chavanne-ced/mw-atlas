<?php

namespace App\Command\cron;

use App\Command\MwCommand;
use App\Entity\Year;
use Exception;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToHp:Data',
    description: 'Import all datas from Igor & Sync all from Igor to Mw',
)]
class ImportAndSyncDataCommand extends MwCommand
{
    #[Required] public LoggerInterface $logger;
    private bool $error = false;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->io->title('-[ Starting Import & Sync Datas ]-');

            $commands = [
                ['app:IgorToMw:all'],
            ];
            $years = $this->entityManager->getRepository(Year::class)->findBy(['isActive' => true]);
            foreach ($years as $year) {
                $commands[] = ['app:MwToHp:all', '--yearName=' . $year->getName()];
            }

            $this->lauchCommand($commands);
        } catch (Exception $e) {
            $this->error = true;
        }

        return $this->error ? Command::FAILURE : Command::SUCCESS;
    }
}
