<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\TeacherClassGroup;
use App\Repository\Igor\RegionRepository;
use App\Repository\YearRepository;
use App\Service\Igor\Provider\TeacherClassGroupProvider;
use App\Service\Igor\TypeConverter\TeacherClassGroupTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:teacher-class-group',
    description: 'Import teacher class group for Lyon city from Igor to Mw',
    hidden: false,
)]
class TeacherClassGroupImportCommand extends MwCommand
{
    private const LYON_REGION = 2;

    #[Required] public TeacherClassGroupTypeConverter $converter;
    #[Required] public RegionRepository $regionRepository;
    #[Required] public YearRepository $yearRepository;
    #[Required] public TeacherClassGroupProvider $teacherClassGroupProvider;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');
        $lyonRegion = $this->regionRepository->find(self::LYON_REGION);

        foreach ($this->yearRepository->findBy(['isActive' => true]) as $year) {
            $datas = $this->teacherClassGroupProvider->getListTeacherClassGroup($year, $lyonRegion);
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
