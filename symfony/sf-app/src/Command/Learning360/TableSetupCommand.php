<?php

namespace App\Command\Learning360;

use App\Command\MwCommand;
use Doctrine\DBAL\Exception;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:l360:import:setup', description: 'Truncate learning360_object table')]
class TableSetupCommand extends MwCommand
{
    /**
     * @throws Exception
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $connection = $this->entityManager->getConnection();
        $connection->executeStatement('TRUNCATE TABLE learning360_object;');
        $output->writeln('<info>Table "learning360_object" truncated successfully.</info>');

        return Command::SUCCESS;
    }
}
