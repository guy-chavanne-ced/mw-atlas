<?php

namespace App\Command\SyncMwAndYpareo\AccountingEstablishment;

use App\Command\MwCommand;
use App\Entity\AccountingEstablishment;
use App\Service\ImportService;
use App\Service\Ypareo\Provider\AccountingEstablishmentProvider;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:ypareo:import:establishment:update-yapreo-uid',
    description: 'Update ypareo uid field in MW',
    hidden: false,
)]
class UpdateYpareoUidOnAccoutingEstablishmentCommand extends MwCommand
{
    #[Required] public AccountingEstablishmentProvider $accountingEstablishmentProvider;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $datas = $this
            ->accountingEstablishmentProvider
            ->getYpareoAccountingEstablishmentsForUpdateYpareoUid()
            ->toArray([
                'igorUid',
                'ypareoUid',
            ]);
        $this->importService->import(
            $datas,
            AccountingEstablishment::class,
            'igorUid',
            ['inYpareo' => true, 'toSync' => true],
            null,
            2000,
            ImportService::UPDATE,
        );
        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
