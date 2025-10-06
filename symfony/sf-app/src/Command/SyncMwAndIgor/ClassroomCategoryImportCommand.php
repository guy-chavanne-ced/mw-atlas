<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Igor\ClassroomCategory;
use App\Repository\Igor\ClassroomCategoryRepository;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\ClassroomCategoryTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:classroomCategory',
    description: 'Import classroom categories from Igor to Mw',
    hidden: false,
)]
class ClassroomCategoryImportCommand extends MwCommand
{
    #[Required] public ClassroomCategoryTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;
    #[Required] public ClassroomCategoryRepository $classroomCategoryRepository;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorClassroomCategory();

        $this->io->title('import');
        $this->importService->import(
            $datas,
            ClassroomCategory::class,
            'igorUid',
            ['inIgor' => true, 'toSync' => true],
            $this->converter
        );

        $this->classroomCategoryRepository->markToSync();

        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
