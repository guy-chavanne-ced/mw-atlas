<?php

namespace App\Command\DataRecovery;

use App\Command\SyncMwAndIgor\ImportCommand;
use App\Entity\Igor\Classroom;
use App\Entity\Igor\Course;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:Recovery:IgorToMw:courseClassroom',
    description: 'Import brands from Igor to Mw',
)]
class CourseClassroomImportCommand extends ImportCommand
{
//    #[Required] public CourseTypeConverter $converter;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        //get datas from file
        $datas = $this->csvService->getData($this->getName());

        //remove classrooms
        $courseUids = [];
        foreach ($datas as $data) {
            $course = $this->entityManager->getRepository(Course::class)->findOneBy([
                'igorUid' => $data['course']
            ]);
            if ($course && !key_exists($data['course'], $courseUids)) {
                $courseUids[$data['course']] = null;
                foreach ($course->getClassrooms() as $classroom) {
                    $course->removeClassroom($classroom);
                }
            }
        }

        foreach ($datas as $data) {
            $course = $this->entityManager->getRepository(Course::class)->findOneBy([
                'igorUid' => $data['course']
            ]);
            $classroom = $this->entityManager->getRepository(Classroom::class)->findOneBy([
                'igorUid' => $data['classroom']
            ]);


            if ($course && $classroom) {
                $course->addClassroom($classroom);
                $this->entityManager->persist($course);
            }
        }

        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
