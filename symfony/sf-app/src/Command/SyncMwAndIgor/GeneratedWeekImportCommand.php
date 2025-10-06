<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\GeneratedWeek;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\GeneratedWeekTypeConverter;
use App\Service\ImportService;
use App\Service\YearService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:generatedWeek',
)]
class GeneratedWeekImportCommand extends MwCommand
{
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;
    #[Required] public GeneratedWeekTypeConverter $typeConverter;
    #[Required] public YearService $yearService;

    protected function configure(): void
    {
        $this
            ->addOption('start', null, InputOption::VALUE_OPTIONAL)
            ->addOption('stop', null, InputOption::VALUE_OPTIONAL)
            ->addOption('past', null, InputOption::VALUE_NONE)
            ->addOption('future', null, InputOption::VALUE_NONE);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas ');

        if ($input->getOption('past')) {
            $start = $this->yearService->getFirstDay();
            $stop = new \DateTimeImmutable('today');
            $stop = $stop
                ->sub(new \DateInterval('P' . $stop->format('N') - 1 . 'D'))
                ->setTime(0, 0);
            $stop = $stop->add(new \DateInterval('P21D'));
        } elseif ($input->getOption('future')) {
            $start = new \DateTimeImmutable('today');
            $start = $start
                ->sub(new \DateInterval('P' . $start->format('N') - 1 . 'D'))
                ->setTime(0, 0);
            $stop = $this->yearService->getLastDay();
        } else {
            $start = $input->getOption('start') ? new \DateTimeImmutable($input->getOption('start')) : null;
            $stop = $input->getOption('stop') ? new \DateTimeImmutable($input->getOption('stop')) : null;
        }

        if ($start === null || $stop === null) {
            $nbWeek = 3;
            $now = new \DateTimeImmutable('now');
            $start = $now
                ->sub(new \DateInterval('P' . $now->format('N') - 1 . 'D'))
                ->setTime(0, 0);
            $stop = $start
                ->add(new \DateInterval('P' . $nbWeek * 7 . 'D'));
        }

        $this->io->info(
            'get generated week between ' . $start->format('Y-m-d') . ' 00:00 and ' . $stop->format('Y-m-d') . ' 00:00'
        );

        $idsBeforeImport = $this->entityManager->getRepository(GeneratedWeek::class)->getIdsInIgor($start, $stop);

        $datas = $this->sqlIgorService->getGeneratedWeek($start, $stop);

        $this->io->title('import');
        $this->importService->import(
            datas: $datas,
            fullClassname: GeneratedWeek::class,
            uniqKey: 'igorUid',
            converter: $this->typeConverter,
        );

        $notInIgorIds = array_diff(
            $idsBeforeImport,
            $this->importService->upToDateIds,
            $this->importService->updatedIds,
        );

        !empty($notInIgorIds) && $this->entityManager->getRepository(GeneratedWeek::class)->delete($notInIgorIds);

        $this->importService->countDelete = count($notInIgorIds);
        $this->result = $this->importService->printResult();

        return Command::SUCCESS;
    }
}
