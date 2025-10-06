<?php

namespace App\Command\SyncMwAndHp;

use App\Command\MwCommand;
use App\Entity\TeacherClassGroup;
use App\Repository\YearRepository;
use App\Service\Hyperplanning\Provider\TeacherClassGroupProvider;
use App\Service\Hyperplanning\TypeConverter\TeacherClassGroupTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:MwToHp:update-teacher-class-group',
    description: 'Insert / Update teacher class group from courses of hp',
    hidden: false,
)]
class TeacherClassGroupImportCommand extends MwCommand
{
    #[Required] public TeacherClassGroupTypeConverter $converter;
    #[Required] public YearRepository $yearRepository;
    #[Required] public TeacherClassGroupProvider $teacherClassGroupProvider;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');

        foreach ($this->yearRepository->findBy(['isActive' => true]) as $year) {
            $datas = $this->teacherClassGroupProvider->getListTeacherClassGroup($year)->toArray([
                'teacher',
                'classGroup',
                'year',
            ]);
            $this->io->title('import');
            $this->importService->import(
                datas: $datas,
                fullClassname: TeacherClassGroup::class,
                uniqKey: 'teacher',
                converter: $this->converter,
                actions: ImportService::CREATE,
                clearCounters: false
            );
        }

        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
