<?php

namespace App\Command\DataRecovery;

use App\Command\SyncMwAndHp\HpSyncCommand;
use App\Entity\Igor\Course;
use App\Entity\Teacher;
use App\Service\Hyperplanning\HpCourseService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:Recovery:MwToHp:course',
    description: 'Sync modules from Mw to Hp',
)]
class CourseRecoveryCommand extends HpSyncCommand
{
    #[Required] public HpCourseService $hpService;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->io->title('-[ MW -> HP: SYNC COURSE ]-');

        if (isset($error)) {
            $this->io->error($error);
            return Command::FAILURE;
        }

        !isset($courses)
        && $courses = $this->entityManager->getRepository(Course::class)->findAll();

        $this->io->writeln(count($courses) . " Courses to sync");


        $johnDoe = $this->entityManager->getRepository(Teacher::class)->findOneBy(['igorUid' => 'JOHN_DOE']);

        $this->hpService->initFamilies(['ECOLE'], ['ECOLE']);

        $progressBar = new ProgressBar(new ConsoleOutput(), count($courses));
        $progressBar->start();

        foreach ($courses as $course) {
            $progressBar->advance();

            !$course->getTeacher()
            && $course->setTeacher($johnDoe);

            $this->hpService->courseSync($course);
            $this->entityManager->persist($course);
        }
        $progressBar->finish();
        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
