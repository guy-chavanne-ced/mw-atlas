<?php

namespace App\Command\DataRecovery;

use App\Command\MwCommand;
use App\Service\Hyperplanning\HpCourseService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:Recovery:HpToMw:CourseFirstSync',
    description: 'Add a short description for your command',
)]
class FirstSyncCoursesHpCommand extends MwCommand
{
    #[Required] public HpCourseService $hpCourseService;

    protected function configure(): void
    {
        $this
            ->addOption('start', null, InputOption::VALUE_OPTIONAL)
            ->addOption('stop', null, InputOption::VALUE_OPTIONAL);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $countUpdate = $countCreation = 0;

        $io = new SymfonyStyle($input, $output);

        $start = $input->getOption('start') ? new \DateTimeImmutable($input->getOption('start')) : null;
        $stop = $input->getOption('stop') ? new \DateTimeImmutable($input->getOption('stop')) : null;

        $io->title('-[ Demarrage de la commande 1ere sync des cours HP]-');
        $io->info('de ' . $start->format('d/m/Y') . ' 00:00 à ' . $stop->format('d/m/Y') . ' 23:59');

        $this->hpCourseService->getCoursesUids($start, $stop);

        $childrenSessions = $this->hpCourseService->getChildrenSessions();

        $io->writeln(count($childrenSessions) . ' children sessions to compute');

        $progressBar = new ProgressBar(new ConsoleOutput(), count($childrenSessions));
        $progressBar->start();

        foreach ($childrenSessions as $k => $sessions) {
            $progressBar->advance();
            if ($sessions) {
                foreach ($sessions as $session) {
                    $this->hpCourseService->parseHpSession($session, $k, false);
                    $course = $this->hpCourseService->getCourse($session);

                    if (!$course->getHpUpdatedAt()) {
                        $course->setHpUpdatedAt($session['updatedAt']);
                        $course->setHpFatherUpdatedAt($session['fatherUpdatedAt']);

                        $this->entityManager->persist($course);
                    }
                }
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();

        $simplesSessions = $this->hpCourseService->getSimplesSessions();

        $io->writeln(count($simplesSessions) . ' simples sessions to compute');

        $progressBar = new ProgressBar(new ConsoleOutput(), count($simplesSessions));
        $progressBar->start();
        foreach ($simplesSessions as $k => $sessions) {
            $progressBar->advance();
            if ($sessions) {
                foreach ($sessions as $session) {
                    $this->hpCourseService->parseHpSession($session, $k, true);
                    $course = $this->hpCourseService->getCourse($session);

                    if (!$course->getHpUpdatedAt()) {
                        $course->setHpUpdatedAt($session['updatedAt']);
                        $course->setHpFatherUpdatedAt($session['fatherUpdatedAt']);

                        $this->entityManager->persist($course);
                    }
                }
            }
        }
        $progressBar->finish();
        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
