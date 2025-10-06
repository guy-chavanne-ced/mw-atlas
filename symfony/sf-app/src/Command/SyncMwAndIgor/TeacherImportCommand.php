<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Teacher;
use App\Repository\TeacherRepository;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\TeacherTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:teacher',
    description: 'Import teachers from Igor to MW',
    hidden: false,
)]
class TeacherImportCommand extends MwCommand
{
    #[Required] public TeacherTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        /** @var TeacherRepository $teacherRepository */
        $teacherRepository = $this->entityManager->getRepository(Teacher::class);
        $idsBeforeImport = $teacherRepository->getIdsInIgor();

        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorTeacher();

        $this->io->title('import');
        $this->importService->import(
            $datas,
            Teacher::class,
            'igorUid',
            ['inIgor' => true, 'toSync' => true],
            $this->converter
        );
        $notInIgorIds = array_diff(
            $idsBeforeImport,
            $this->importService->upToDateIds,
            $this->importService->updatedIds,
        );

        $this->importService->countDelete = count($notInIgorIds);
        $this->result = $this->importService->printResult();

        $teacherRepository->markNotInIgor($notInIgorIds);
        $teacherRepository->markToSync();

        return Command::SUCCESS;
    }
}
