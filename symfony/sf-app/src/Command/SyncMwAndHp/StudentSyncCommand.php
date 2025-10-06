<?php

namespace App\Command\SyncMwAndHp;

use App\Entity\Student;
use App\Service\Hyperplanning\HpStudentService;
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
    name: 'app:MwToHp:student',
    description: 'Sync students from Mw to Hp',
)]
class StudentSyncCommand extends HpSyncCommand
{
    #[Required] public HpStudentService $hpService;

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
        $this->io->title('-[ MW -> HP: SYNC STUDENTS ]-');

        $year = $this->getYear($input);
        if (!$year) {
            return Command::FAILURE;
        }

        $this->hpService->init($year, $this->hpParameters);

        ['objects' => $students, 'error' => $error]
            = $this->getFromCommandLine(Student::class, $input, $year);

        if (isset($error)) {
            $this->io->error($error);
            return Command::FAILURE;
        }

        !isset($students)
        && $students = $this->entityManager->getRepository(Student::class)->findForHpSync($year);

        $this->io->writeln(count($students) . ' students to sync');
        $progressBar = new ProgressBar(new ConsoleOutput(), count($students));
        $progressBar->start();

        $count = 0;
        foreach ($students as $student) {
            $progressBar->advance();
            if ($this->hpService->studentSync($student, $year)) {
                $count++;
                $this->entityManager->persist($student);
                $count % 500 === 0 && $count > 0
                && $this->entityManager->flush();
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();

        $this->result = json_encode(['compute' => count($students), 'sync' => $count], JSON_PRETTY_PRINT);

        return Command::SUCCESS;
    }
}
