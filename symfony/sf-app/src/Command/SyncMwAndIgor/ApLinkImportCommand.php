<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Igor\ApLink;
use App\Entity\Igor\ClassGroup;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\ApLinkTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:apLink',
    description: 'Add a short description for your command',
)]
class ApLinkImportCommand extends MwCommand
{
    #[Required] public ApLinkTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $datas = $this->sqlIgorService->getIgorApLinks();
        $idsBeforeImport = $this->entityManager->getRepository(ApLink::class)->getIdsInIgor();

        $this->importService->import(
            datas: $datas,
            fullClassname: ApLink::class,
            uniqKey: 'linkedAp',
            converter: $this->converter,
            actions: ImportService::CREATE,
        );

        $idsAfterImport = $this->entityManager->getRepository(ApLink::class)->getIdsInIgor();

        $newIds = array_diff($idsAfterImport, $idsBeforeImport);

        $deletedIds = array_diff(
            $idsBeforeImport,
            $this->importService->upToDateIds,
            $this->importService->updatedIds,
        );

        $this->entityManager->getRepository(ClassGroup::class)->markToHpSyncFromApLinks(
            array_merge($newIds ?: [], $deletedIds ?: [])
        );

        $this->entityManager->getRepository(ApLink::class)->delete($deletedIds);

        $this->importService->countDelete = count($deletedIds);
        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
