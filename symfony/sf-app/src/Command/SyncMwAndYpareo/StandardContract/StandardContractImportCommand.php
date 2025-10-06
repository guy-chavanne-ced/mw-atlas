<?php

namespace App\Command\SyncMwAndYpareo\StandardContract;

use App\Command\MwCommand;
use App\Entity\StandardContract;
use App\Repository\StandardContractRepository;
use App\Service\ImportService;
use App\Service\Ypareo\Provider\StandardContractProvider;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:ypareo:import:standard-contract',
    description: 'Import standardContract from Ypareo to Mw',
    hidden: false,
)]
class StandardContractImportCommand extends MwCommand
{
    #[Required] public ImportService $importService;
    #[Required] public StandardContractRepository $standardContractRepository;
    #[Required] public StandardContractProvider $standardContractProvider;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $idsBeforeImport = $this->standardContractRepository->getIdsInYpareo();
        $this->io->title('get datas');
        $datas = $this->standardContractProvider->findAll()->toArray([
            'ypareoUid',
            'label',
            'isEnabled',
        ]);
        $this->io->title('import');
        $this->importService->import(
            $datas,
            StandardContract::class,
            'ypareoUid',
        );
        $notInYpareoIds = array_diff(
            $idsBeforeImport,
            $this->importService->upToDateIds,
            $this->importService->updatedIds,
        );

        $this->importService->countDelete = \count($notInYpareoIds);
        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
