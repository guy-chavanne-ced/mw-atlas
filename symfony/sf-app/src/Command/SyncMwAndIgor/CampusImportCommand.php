<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Igor\Campus;
use App\Service\Igor\SqlIgorService;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:campus',
    description: 'Import campus from Igor toMw',
    hidden: false,
)]
class CampusImportCommand extends MwCommand
{
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorCampus();

        $this->io->title('import');
        $this->importService->import(
            $datas,
            Campus::class,
            'igorUid'
        );
        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
