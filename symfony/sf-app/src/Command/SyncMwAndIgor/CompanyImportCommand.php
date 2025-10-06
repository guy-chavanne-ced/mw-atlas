<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Company;
use App\Service\Igor\SqlIgorService;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:company',
    description: 'Add a short description for your command',
)]
class CompanyImportCommand extends MwCommand
{
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorCompany();

        $this->io->title('import');
        $this->importService->import(
            $datas,
            fullClassname: Company::class,
            uniqKey: 'igorUid',
            flags: ['inIgor' => true, 'toSync' => true],
            actions: ImportService::CREATE + ImportService::UPDATE
        );
        $this->result = $this->importService->printResult();

//        $this->entityManager->getRepository(Company::class)->markToSync();//todo check is ready

        return Command::SUCCESS;
    }
}
