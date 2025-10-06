<?php

namespace App\Command\SyncMwAndHp;

use App\Entity\Teacher;
use App\Service\Hyperplanning\HpTeacherService;
use App\Service\YearService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Lock\LockFactory;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:MwToHp:teacher',
    description: 'Sync teachers from Mw to Hp',
)]
class TeacherSyncCommand extends HpSyncCommand
{
    #[Required] public HpTeacherService $hpService;
    #[Required] public YearService $yearService;

    public function __construct(
        public $hpParameters,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger,
        LockFactory $lockFactory
    ) {
        parent::__construct($entityManager, $logger, $lockFactory);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('-[ MW -> HP: SYNC TEACHERS ]-');

        $year = $this->getYear($input);
        if (!$year) {
            return Command::FAILURE;
        }

        $this->hpService->init($year, $this->hpParameters);

        ['objects' => $teachers, 'error' => $error] = $this->getFromCommandLine(Teacher::class, $input, $year);

        if (isset($error)) {
            $this->io->error($error);
            return Command::FAILURE;
        }

        $years = [$year];
        $years[] = $this->yearService->getPreviousYear($year, 1);
        $years[] = $this->yearService->getPreviousYear($year, 2);

        !isset($teachers)
        && $teachers = $this->entityManager->getRepository(Teacher::class)->findForHpSync($years);

        $this->io->writeln(count($teachers) . ' teachers to sync');

        $progressBar = new ProgressBar(new ConsoleOutput(), count($teachers));
        $progressBar->start();

        $count = 0;
        foreach ($teachers as $teacher) {
            $progressBar->advance();
            if ($this->hpService->teacherSync($teacher, $year)) {
                $count++;
                $this->entityManager->persist($teacher);
                $count % 500 === 0 && $count > 0
                && $this->entityManager->flush();
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();

        $this->result = json_encode(['compute' => count($teachers), 'sync' => $count], JSON_PRETTY_PRINT);

        return Command::SUCCESS;
    }
}
