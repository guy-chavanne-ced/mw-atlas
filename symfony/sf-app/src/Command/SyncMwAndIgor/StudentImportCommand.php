<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\LogStudent;
use App\Entity\Student;
use App\Repository\StudentRepository;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\StudentTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:student',
    description: 'Import students from Igor to Mw',
)]
class StudentImportCommand extends MwCommand
{
    #[Required] public StudentTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        /** @var StudentRepository $studentRepository */
        $studentRepository = $this->entityManager->getRepository(Student::class);
        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorStudent();

        $this->io->title('import');
        $this->importService->import(
            datas: $datas,
            fullClassname: Student::class,
            uniqKey: 'igorPersonUid',
            flags: ['inIgor' => true, 'toSync' => true],
            converter: $this->converter,
            actions: ImportService::CREATE + ImportService::UPDATE + ImportService::DELETE,
            getIdsMethod: Student::class . ':' . 'getIdsInIgor',
            onDeleteAction: Student::class . ':' . 'markNotInIgor',
            logClass: LogStudent::class
        );

        $this->result = $this->importService->printResult();
        $studentRepository->markToSync();

        return Command::SUCCESS;
    }
}
