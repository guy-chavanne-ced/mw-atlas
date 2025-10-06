<?php

namespace App\EventListener;

use App\Entity\Hp\LogCourseHpSync;
use App\Entity\Igor\Course;
use App\Entity\Igor\CourseModule;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Events;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Service\Attribute\Required;

#[AsEntityListener(event: Events::postUpdate, method: 'postUpdate', entity: CourseModule::class)]
class CourseModuleListener
{
    #[Required] public EntityManagerInterface $entityManager;
    #[Required] public LoggerInterface $logger;

    public function postUpdate(CourseModule $courseModule): void
    {
        $courses = $this->entityManager->getRepository(Course::class)->getOnCourseModuleUpdate($courseModule);

        foreach ($courses as $course) {
            $log = new LogCourseHpSync();
            $log
                ->setAction($course->getIgorUid() ? 'UPDATE' : 'CREATION')
                ->setCourse($course)
                ->setPayload(
                    json_encode([
                        'courseModuleLabel' => $courseModule->getIgorName(),
                    ])
                );

            $course->addLogsCourseHpSync($log);
            $this->entityManager->persist($course);
            $this->entityManager->persist($log);
        }
        $this->entityManager->flush();
    }
}
