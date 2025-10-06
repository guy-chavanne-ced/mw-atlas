<?php

namespace App\Command\Learning360;

use App\Repository\TeacherRepository;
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

#[AsCommand(name: 'app:l360:export:teacher', description: 'Exports teachers to 360Learning')]
class ExportTeacherCommand extends L360MwCommand
{
    public function __construct(
        private readonly TeacherRepository $teacherRepository,
        private readonly SynchronizationService $service,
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
            name: 'teacher-id',
            shortcut: null,
            mode: InputOption::VALUE_REQUIRED,
            description: 'Specific teacher ID to export'
        );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('-[ ATLAS -> 360Learning : EXPORT TEACHERS ]-');

        $userId = $input->getOption('teacher-id');
        if ($userId) {
            $teacher = $this->teacherRepository->find(id: $userId);
            if (!$teacher) {
                $this->io->error("No student found with ID $userId");
                return Command::FAILURE;
            }
            $teachers = [$teacher];
        } else {
            $year = $this->getYear($input);
            if (!$year) {
                return Command::FAILURE;
            }
            $teachers = $this->teacherRepository->findTeachersFor360LearningExport();
        }

        $persistCount = 0;
        $teacherCount = count($teachers);

        $this->io->writeln("$teacherCount teachers to export");

        $progressBar = new ProgressBar(new ConsoleOutput(), $teacherCount);
        $progressBar->start();

        foreach ($teachers as $teacher) {
            $progressBar->advance();
            if (!$teacher->getHpEmailAddress()) {
                $this->io->warning("Teacher {$teacher->getId()} has no HP email");
                continue;
            }

            if ($this->service->synchronize($teacher)) {
                $persistCount++;
                $this->entityManager->persist($teacher);
                $persistCount % 500 === 0 && $persistCount > 0
                && $this->entityManager->flush();
            }
        }

        $progressBar->finish();
        $this->entityManager->flush();

        $this->result = json_encode([
            'compute' => $teacherCount,
            'sync' => $persistCount
        ], JSON_PRETTY_PRINT);

        return Command::SUCCESS;
    }
}
