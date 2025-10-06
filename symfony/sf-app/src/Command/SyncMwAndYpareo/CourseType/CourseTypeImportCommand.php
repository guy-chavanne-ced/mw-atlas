<?php

namespace App\Command\SyncMwAndYpareo\CourseType;

use App\Command\MwCommand;
use App\Entity\CourseType;
use App\Repository\CourseTypeRepository;
use App\Service\ImportService;
use App\Service\Ypareo\Provider\CourseTypeProvider;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:ypareo:import:course-type',
    description: 'Import course type from Ypareo to Mw',
    hidden: false,
)]
class CourseTypeImportCommand extends MwCommand
{
    #[Required] public ImportService $importService;
    #[Required] public CourseTypeRepository $courseTypeRepository;
    #[Required] public CourseTypeProvider $courseTypeProvider;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $idsBeforeImport = $this->courseTypeRepository->getIdsInYpareo();
        $this->io->title('get datas');
        $datas = $this->courseTypeProvider->findAll()->toArray([
            'ypareoUid',
            'name',
        ]);
        $this->io->title('import');
        $this->importService->import(
            $datas,
            CourseType::class,
            'ypareoUid',
        );
        $notInYpareoIds = array_diff(
            $idsBeforeImport,
            $this->importService->upToDateIds,
            $this->importService->updatedIds,
        );

        $this->importService->countDelete = \count($notInYpareoIds);
        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
