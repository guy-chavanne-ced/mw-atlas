<?php

namespace App\Command\SyncMwAndYpareo\AccountingEstablishment;

use App\Command\MwCommand;
use App\Entity\AccountingEstablishment;
use App\Repository\AccountingEstablishmentRepository;
use App\Service\ImportService;
use App\Service\Ypareo\Provider\AccountingEstablishmentProvider;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:ypareo:import:establishment',
    description: 'Import accountingEstablishments from Ypareo to Mw',
    hidden: false,
)]
class AccountingEstablishmentImportCommand extends MwCommand
{
    #[Required] public ImportService $importService;
    #[Required] public AccountingEstablishmentRepository $accountingEstablishmentRepository;
    #[Required] public AccountingEstablishmentProvider $accountingEstablishmentProvider;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $idsBeforeImport = $this->accountingEstablishmentRepository->getIdsInYpareo();
        $this->io->title('get datas');
        $datas = $this->accountingEstablishmentProvider->findAll()->toArray([
            'igorUid',
            'ypareoUid',
            'name',
        ]);
        $this->io->title('import');
        $this->importService->import(
            $datas,
            AccountingEstablishment::class,
            'ypareoUid',
            ['inYpareo' => true, 'toSync' => true],
        );
        $notInYpareoIds = array_diff(
            $idsBeforeImport,
            $this->importService->upToDateIds,
            $this->importService->updatedIds,
        );

        $this->importService->countDelete = \count($notInYpareoIds);
        $this->result = $this->importService->printResult();

        $this->accountingEstablishmentRepository->markNotInYpareo($notInYpareoIds);

        return Command::SUCCESS;
    }
}
