<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\TrainingPeriod;
use App\Entity\TrainingPeriodYear;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\TrainingPeriodTypeConverter;
use App\Service\Igor\TypeConverter\TrainingPeriodYearTypeConverter;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:trainingPeriod',
    description: 'Add a short description for your command',
)]
class TrainingPeriodImportCommand extends MwCommand
{
    #[Required] public TrainingPeriodTypeConverter $trainingPeriodTypeConverter;
    #[Required] public TrainingPeriodYearTypeConverter $trainingPeriodYearTypeConverter;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('TrainingPeriod: get datas');
        $datas = $this->sqlIgorService->getIgorTrainingPeriod();

        $this->importService->import(
            $datas,
            fullClassname: TrainingPeriod::class,
            uniqKey: 'igorUid',
            flags: ['inIgor' => true],
            converter: $this->trainingPeriodTypeConverter
        );

        $this->result = "trainingPeriod: " . $this->importService->printResult();

        $this->io->title('TrainingPeriodYear: get datas');
        $datas = $this->sqlIgorService->getIgorTrainingPeriodYears();

        $this->importService->import(
            $datas,
            fullClassname: TrainingPeriodYear::class,
            converter: $this->trainingPeriodYearTypeConverter
        );

        $this->result .= "\ntrainingPeriodYear: " . $this->importService->printResult();

        return Command::SUCCESS;
    }
}
