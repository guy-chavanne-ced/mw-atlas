<?php

namespace App\Command\SyncMwAndYpareo\Teacher;

use App\Command\MwCommand;
use App\Entity\Teacher;
use App\Repository\TeacherRepository;
use App\Service\Igor\TypeConverter\TeacherTypeConverter;
use App\Service\ImportService;
use App\Service\Ypareo\Provider\TeacherProvider;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:ypareo:import:teacher',
    description: 'Import teachers from Ypareo to MW',
    hidden: false,
)]
class TeacherImportCommand extends MwCommand
{
    #[Required] public TeacherTypeConverter $converter;
    #[Required] public ImportService $importService;
    #[Required] public TeacherRepository $teacherRepository;
    #[Required] public TeacherProvider $teacherProvider;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $idsBeforeImport = $this->teacherRepository->getIdsInYpareo();
        $this->io->title('get datas');
        $datas = $this->teacherProvider->findAll()->toArray([
            'igorUid',
            'ypareoUid',
            'socialSecurityNumber',
            'name',
            'birthName',
            'firstName',
            'civility',
            'birthDate',
        ]);
        $this->io->title('import');
        $this->importService->import(
            $datas,
            Teacher::class,
            'ypareoUid',
            ['inYpareo' => true, 'toSync' => true],
            $this->converter
        );
        $notInIgorIds = array_diff(
            $idsBeforeImport,
            $this->importService->upToDateIds,
            $this->importService->updatedIds,
        );

        $this->importService->countDelete = count($notInIgorIds);
        $this->result = $this->importService->printResult();

        $this->teacherRepository->markNotInYpareo($notInIgorIds);
        $this->teacherRepository->markToSync();

        return Command::SUCCESS;
    }
}
