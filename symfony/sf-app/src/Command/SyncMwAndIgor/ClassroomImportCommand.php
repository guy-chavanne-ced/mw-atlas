<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Igor\Classroom;
use App\Repository\Igor\ClassroomRepository;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\ClassroomTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:classroom',
    description: 'Add a short description for your command',
)]
class ClassroomImportCommand extends MwCommand
{
    #[Required] public ClassroomTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;
    #[Required] public ClassroomRepository $classroomRepository;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorClassroom();

        $this->io->title('import');

        $idsBeforeImport = $this->classroomRepository->getIdsInIgor();
        $this->importService->import(
            datas: $datas,
            fullClassname: Classroom::class,
            uniqKey: 'igorUid',
            flags: ['toSync' => true],
            converter: $this->converter
        );
        $notInIgorIds = array_diff(
            $idsBeforeImport,
            $this->importService->upToDateIds,
            $this->importService->updatedIds,
        );

        $this->importService->countDelete = count($notInIgorIds);

        $this->result = $this->importService->printResult();
        $this->classroomRepository->markNotInIgor($notInIgorIds);
        $this->classroomRepository->markToSync();

        return Command::SUCCESS;
    }
}
