<?php

namespace App\Command\ComputeFile;

use App\Command\MwCommand;
use App\Entity\Igor\Course;
use App\Service\Igor\IgorCourseService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Lock\LockFactory;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:computeFile:deleteCourse',
)]
class DeleteCourseCommand extends MwCommand
{
    #[Required] public IgorCourseService $igorCourseService;

    public function __construct(
        EntityManagerInterface $entityManager,
        LoggerInterface $logger,
        LockFactory $lockFactory,
        private readonly string $path
    ) {
        parent::__construct($entityManager, $logger, $lockFactory);
    }

    protected function configure(): void
    {
        $this
            ->addOption('fileName', null, InputOption::VALUE_REQUIRED, 'fileName');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $fileName = $input->getOption('fileName');

        $count = 0;

        $igorUids = [];
        if ($handle = fopen($this->path . '/' . $fileName, "r")) {
            while (($line = fgets($handle)) !== false) {
                if ($count > 0) {
                    $data = explode(';', $line);
                    $igorUids[] = $data[0];
                }
                $count++;
            }

            fclose($handle);
        }

        $today = new \DateTimeImmutable('today');
        $tomorrow = new \DateTimeImmutable('tomorrow');
        $countNotFound = 0;
        $countInPast = 0;
        $countToday = 0;
        $countInFuture = 0;

        $startPast = null;
        $stopPast = null;
        $startFuture = null;
        $stopFuture = null;

        foreach ($igorUids as $igorUid) {
            $course = $this->entityManager->getRepository(Course::class)->findOneBy(['igorUid' => $igorUid]);
            if ($course) {
                if ($course->getStartAt() < $today) {
                    $countInPast++;

                    $startPast = ($startPast && ($course->getStartAt() > $startPast))
                        ? $startPast
                        : $course->getStartAt();
                    $stopPast = ($stopPast && ($course->getStartAt() < $stopPast))
                        ? $stopPast
                        : $course->getStartAt();
                } elseif ($course->getStartAt() < $tomorrow) {
                    $countToday++;
                } else {
                    $countInFuture++;

                    $startFuture = ($startFuture && ($course->getStartAt() > $startFuture))
                        ? $startFuture
                        : $course->getStartAt();
                    $stopFuture = ($stopFuture && ($course->getStartAt() < $stopFuture))
                        ? $stopFuture
                        : $course->getStartAt();
                }
            } else {
                $countNotFound++;
            }
        }

        $io->error('WARNING: This script is use for DELETE COURSES TO IGOR');
        $io->success('COURSES INFORMATION:');
        $io->writeln('courses not found in MW: ' . $countNotFound);

        if ($countInPast == 0) {
            $io->writeln(
                'courses in past: ' . $countInPast
            );
        } else {
            $io->writeln(
                'courses in past (' . $startPast->format('d/m/Y') . ' - ' . $stopPast->format(
                    'd/m/Y'
                ) . '): ' . $countInPast
            );
        }

        $io->writeln('courses today: ' . $countToday);

        if ($countInFuture == 0) {
            $io->writeln(
                'courses in future: ' . $countInFuture
            );
        } else {
            $io->writeln(
                'courses in future (' . $startFuture->format('d/m/Y') . ' - ' . $stopFuture->format(
                    'd/m/Y'
                ) . '): ' . $countInFuture
            );
        }

        $continue = $io->confirm('Do you want to continue and delete courses?', false);

        if ($continue) {
            $io->success('Run deletion');
        } else {
            $io->success('Deletion is aborted');
            return Command::SUCCESS;
        }

        foreach ($igorUids as $k => $igorUid) {
            $course = new Course();
            $course->setIgorUid($igorUid);

            $payload = $this->igorCourseService->getDeletePayload($course);

            $statusCode = '000';
            try {
                $response = $this->igorCourseService->send($payload, 'DELETE');
                $statusCode = $response->getStatusCode();
            } catch (\Exception) {
            }

            $io->writeln("$k;$igorUid;$statusCode");
        }

        return Command::SUCCESS;
    }
}
