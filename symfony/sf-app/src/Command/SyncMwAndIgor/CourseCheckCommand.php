<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Service\Igor\IgorCourseService;
use App\Service\Igor\SqlIgorService;
use App\Service\Igor\TypeConverter\IgorCourseTypeConverter;
use App\Service\IgorCheckService;
use App\Service\ImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:IgorToMw:courseCheck',
    description: 'Compare Mw courses with Igor',
)]
class CourseCheckCommand extends MwCommand
{
    #[Required] public IgorCheckService $igorCheckService;
    #[Required] public SqlIgorService $sqlIgorService;
    #[Required] public ImportService $importService;
    #[Required] public IgorCourseService $igorCourseService;
    #[Required] public IgorCourseTypeConverter $igorCourseTypeConverter;

    protected function configure(): void
    {
        $this
            ->addOption('start', null, InputOption::VALUE_OPTIONAL)
            ->addOption('stop', null, InputOption::VALUE_OPTIONAL)
            ->addOption('week', null, InputOption::VALUE_OPTIONAL)
            ->addOption('apCodes', null, InputOption::VALUE_OPTIONAL);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('get datas');

        $week = $input->getOption('week') ?: null;
        $start = $input->getOption('start') ? new \DateTimeImmutable($input->getOption('start')) : null;
        $stop = $input->getOption('stop') ? new \DateTimeImmutable($input->getOption('stop')) : null;

        if ($week) {
            $today = new \DateTimeImmutable('today');
            $start = $today
                ->sub(new \DateInterval('P' . $today->format('N') - 1 . 'D'))
                ->setTime(0, 0);
            $stop = $start->add(new \DateInterval('P' . ($week * 7 - 1) . 'D'));
        }

        if (!$start || !$stop) {
            $start = new \DateTimeImmutable('today');
            $stop = new \DateTimeImmutable('tomorrow');
        }

        $apCodes = $input->getOption('apCodes');
        $apCodes = $apCodes ?: $this->igorCheckService->getApCodes();

        $this->io->title('Compare courses: Igor vs MwHp');
        $this->io->info('from ' . $start->format('d/m/Y') . ' 00:00 to ' . $stop->format('d/m/Y') . ' 23:59');

        $this->igorCheckService->getIgorData($start, $stop, $apCodes);
        $this->igorCheckService->getMwData($start, $stop, $apCodes);

        $this->igorCheckService->sortDatas();

        $this->igorCheckService->compareIgorWithMw();
        $this->igorCheckService->manageNotInIgor();
        $this->result = $this->igorCheckService->printStat();

        $this->igorCheckService->manageNotInMw($start, $stop);

        return Command::SUCCESS;
    }
}
