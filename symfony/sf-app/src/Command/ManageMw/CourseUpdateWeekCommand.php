<?php

namespace App\Command\ManageMw;

use App\Command\MwCommand;
use App\Entity\Igor\Course;
use App\Entity\Week;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:manageMw:courseUpdateWeek',
)]
class CourseUpdateWeekCommand extends MwCommand
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $ids = [];
        foreach ($this->entityManager->getRepository(Week::class)->findAll() as $res) {
            for ($i = 0; $i < 7; $i++) {
                $day = $res->getStartAt()->add(new \DateInterval('P' . $i . 'D'));
                $ids[$day->format('Y-m-d')] = $res->getId();
            }
        }

        $courses = $this->entityManager->getRepository(Course::class)->findBy(['week' => null]);

        foreach ($courses as $k => $course) {
            $course->setWeek(
                $course->getStartAt()
                    ? $this->entityManager->getReference(
                        Week::class,
                        $ids[$course->getStartAt()->format('Y-m-d')]
                    )
                    : null
            );
            $this->entityManager->persist($course);

            if ($k && $k % 10000 === 0) {
                $this->entityManager->flush();
                $io->comment('flush ' . $k);
            }
        }
        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
