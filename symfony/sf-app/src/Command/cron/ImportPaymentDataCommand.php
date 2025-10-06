<?php

namespace App\Command\cron;

use App\Command\MwCommand;
use App\Entity\PaymentDataImport;
use App\Repository\YearRepository;
use Exception;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:payment-data:import',
    description: 'Payment data import to middleware',
)]
class ImportPaymentDataCommand extends MwCommand
{
    #[Required] public YearRepository $yearRepository;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $lastActiveYear = $this->yearRepository->getLastActiveYear();
            $yearName = $lastActiveYear->getName();
            $this->io->title('-[ Starting import ]-');
            $this->lauchCommand([
                ['app:HpToMw:course', \sprintf('--yearName=%s', $yearName)],
                ['app:ypareo:import:all'],
            ]);
            $paymentDataImport = (new PaymentDataImport())->setSynchronizationDate(new \DateTimeImmutable());
            $this->entityManager->persist($paymentDataImport);
            $this->entityManager->flush();
        } catch (Exception $e) {
            $this->io->error($e->getMessage());

            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
