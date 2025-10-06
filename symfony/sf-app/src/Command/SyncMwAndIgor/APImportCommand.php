<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\ActionProduction;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\APTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:ap',
    description: 'Add a short description for your command',
)]
class APImportCommand extends MwCommand
{
    #[Required] public APTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorAP();

        $idsBeforeImport = $this->entityManager->getRepository(ActionProduction::class)->getIdsInIgor();
        $this->io->title('import');
        $this->importService->import(
            $datas,
            ActionProduction::class,
            'igorUid',
            converter: $this->converter
        );
        $notInIgorIds = array_diff(
            $idsBeforeImport,
            $this->importService->upToDateIds,
            $this->importService->updatedIds,
        );
        $this->importService->countDelete = count($notInIgorIds);

        $this->result = $this->importService->printResult();
        $this->entityManager->getRepository(ActionProduction::class)->markNotInIgor($notInIgorIds);

        return Command::SUCCESS;
    }
}
