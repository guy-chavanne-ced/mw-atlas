<?php

namespace App\Command\SyncMwAndIgor;

use App\Command\MwCommand;
use App\Entity\Igor\Course;
use App\Service\Igor\IgorCourseService;
use App\Service\YearService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:MwToIgor:course',
    description: 'Sync courses from Mw to Igor.',
    aliases: ['app:MwToIgor:Course']
)]
class CoursesSyncIgorCommand extends MwCommand
{
    #[Required] public IgorCourseService $igorCourseService;
    #[Required] public YearService $yearService;

    protected function configure(): void
    {
        $this
            ->addOption('igorUid', null, InputOption::VALUE_REQUIRED)
            ->addOption('id', null, InputOption::VALUE_REQUIRED)
            ->addOption('days', null, InputOption::VALUE_OPTIONAL)
            ->addOption('offset', null, InputOption::VALUE_OPTIONAL)
            ->addOption('start', null, InputOption::VALUE_OPTIONAL)
            ->addOption('stop', null, InputOption::VALUE_OPTIONAL)
            ->addOption('week', null, InputOption::VALUE_OPTIONAL)
            ->addOption('end', null, InputOption::VALUE_NONE);
    }

    public function getAction(Course $course)
    {
        if (!$course->getIgorUid() && $course->getLastLogCourseHpSync()?->getAction() === 'UPDATE') {
            return ('CREATION');
        }
        return $course->getLastLogCourseHpSync()?->getAction();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('-[ Demarrage de la Synchronisation des courses vers Igor ]-');

        $week = $input->getOption('week') ?: null;
        $end = $input->getOption('end');
        $days = $input->getOption('days') ? $input->getOption('days') - 1 : 0;
        $offset = $input->getOption('offset') ?: 0;
        $start = $input->getOption('start') ? new \DateTimeImmutable($input->getOption('start')) : null;
        $stop = $input->getOption('stop') ? new \DateTimeImmutable($input->getOption('stop')) : null;

        if ($end) {
            $start = new \DateTimeImmutable('today');
            $stop = $this->yearService->getLastDay();
        }

        if ($week) {
            $today = new \DateTimeImmutable('today');
            $start = $today
                ->sub(new \DateInterval('P' . $today->format('N') - 1 . 'D'))
                ->setTime(0, 0);
            $stop = $start->add(new \DateInterval('P' . ($week * 7 - 1) . 'D'));
        }

        if (!$start || !$stop) {
            $start = new \DateTimeImmutable('today');
            $start->add(new \DateInterval('P' . $offset . 'D'));

            $stop = clone $start;
            $stop = $stop->add(new \DateInterval('P' . $days . 'D'));
        }

        ($igorUid = $input->getOption('igorUid'))
        && $object = $this->entityManager->getRepository(Course::class)->findOneBy(['igorUid' => $igorUid]);
        ($id = $input->getOption('id'))
        && $object = $this->entityManager->getRepository(Course::class)->findOneBy(['id' => $id]);

        if (isset($object)) {
            $object->setToSync(true);
            $courses = [$object];
        } elseif ($igorUid || $id) {
            $this->io->error('Not Found');
            return Command::FAILURE;
        }

        $stop = $stop->add(new \DateInterval('P1D'));

        !isset($courses)
        && $courses = $this->entityManager->getRepository(Course::class)->getCoursesForIgorSync($start, $stop);

        $this->io->writeln(count($courses) . ' courses to compute');

        foreach ($courses as $course) {
            match ($this->getAction($course)) {
                'CREATION' => $this->igorCourseService->create($course),
                'UPDATE' => $this->igorCourseService->update($course),
                'DELETION' => $this->igorCourseService->delete($course),
            };
            $this->entityManager->flush();
        }

        $this->result = $this->igorCourseService->getResult();
        $this->io->writeln($this->result);

        return Command::SUCCESS;
    }
}
