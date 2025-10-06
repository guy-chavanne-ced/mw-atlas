<?php

namespace App\Command\Learning360;

use App\Repository\StudentRepository;
use App\Service\Learning360\SynchronizationService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Lock\LockFactory;

#[AsCommand(name: 'app:l360:export:student', description: 'Exports students to 360Learning')]
class ExportStudentCommand extends L360MwCommand
{
    public function __construct(
        private readonly SynchronizationService $service,
        private readonly StudentRepository $repository,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger,
        LockFactory $lockFactory
    ) {
        parent::__construct($entityManager, $logger, $lockFactory);
    }

    protected function configure(): void
    {
        parent::configure();
        $this->addOption(
            name: 'student-id',
            shortcut: null,
            mode: InputOption::VALUE_REQUIRED,
            description: 'Specific student ID to export'
        );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('-[ ATLAS -> 360Learning : EXPORT STUDENTS ]-');

        $userId = $input->getOption('student-id');
        if ($userId) {
            $student = $this->repository->find(id: $userId);
            if (!$student) {
                $this->io->error("No student found with ID $userId");
                return Command::FAILURE;
            }
            $students = [$student];
        } else {
            $year = $this->getYear($input);
            if (!$year) {
                return Command::FAILURE;
            }
            $students = $this->repository->findStudentsFor360LearningExport();
        }

        $persistCount = 0;
        $studentsCount = count($students);

        $this->io->writeln("$studentsCount students to export");

        $progressBar = new ProgressBar(new ConsoleOutput(), $studentsCount);
        $progressBar->start();

        foreach ($students as $student) {
            $progressBar->advance();
            if (!$student->getHpEmailAddress()) {
                $this->io->warning("Student {$student->getId()} has no HP email");
                continue;
            }

            if ($this->service->synchronize($student)) {
                $persistCount++;
                $this->entityManager->persist($student);
                $persistCount % 500 === 0 && $persistCount > 0
                && $this->entityManager->flush();
            }
        }

        $progressBar->finish();
        $this->entityManager->flush();

        $this->result = json_encode([
            'compute' => $studentsCount,
            'sync' => $persistCount
        ], JSON_PRETTY_PRINT);

        return Command::SUCCESS;
    }
}
