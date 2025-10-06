<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\ApprenticeshipPeriod;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\ApprenticeshipPeriodTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:apprenticeshipPeriod',
)]
class ApprenticeshipPeriodImportCommand extends MwCommand
{
    #[Required] public ApprenticeshipPeriodTypeConverter $converter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        //todo: gerer les suppressions

        $this->io->title('get datas');
        $datas = $this->sqlIgorService->getIgorApprenticeshipPeriod();

        $this->io->title('import');
        $this->importService->import(
            datas: $datas,
            fullClassname: ApprenticeshipPeriod::class,
            uniqKey: 'apprenticeship',
            converter: $this->converter
        );

        $this->result = $this->importService->printResult();

        //$this->entityManager->getRepository(ApprenticeshipPeriod::class)->markToSync(); //todo:

        return Command::SUCCESS;
    }
}
