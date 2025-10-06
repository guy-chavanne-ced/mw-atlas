<?php

namespace App\Command\cron;

use App\Command\MwCommand;
use Exception;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:ypareo:import:all-update',
    description: 'Synchronizes all from Ypareo to Mw',
)]
class YpareoUpdateAndImportCommand extends MwCommand
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->io->title('-[ Starting import ]-');
            $this->lauchCommand([
                ['app:ypareo:import:course-type'],
                ['app:ypareo:import:standard-contract'],
                ['app:ypareo:import:teacher:update-yapreo-uid'],
                ['app:ypareo:import:establishment:update-yapreo-uid'],
                ['app:ypareo:import:teacher'],
                ['app:ypareo:import:establishment'],
                ['app:ypareo:import:contract'],
                ['app:ypareo:import:contract-line'],
                ['app:ypareo:import:complementary-activity'],
                ['app:course:update-contract-line'],
                ['app:payment-data:import'],
            ]);
        } catch (Exception $e) {
            $this->io->error($e->getMessage());

            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
