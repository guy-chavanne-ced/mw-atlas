<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\AccountingEstablishment;
use App\Service\Igor\SqlIgorService;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:establishment',
    description: 'Import accountingEstablishments from Igor to Mw',
    hidden: false,
)]
class AccountingEstablishmentImportCommand extends MwCommand
{
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get AccountingEstablishments');
        $datas = $this->sqlIgorService->getIgorAccountingEstablishment();

        $this->importService->import(
            $datas,
            AccountingEstablishment::class,
            'igorUid'
        );
        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
