<?php

namespace App\Service\Learning360\Resolver;

use App\Entity\Teacher;
use App\Repository\TeacherRepository;

readonly class TeacherGroupResolver
{
    public function __construct(private TeacherRepository $teacherRepository)
    {
    }


    public function resolve(Teacher $teacher): array
    {
        $groups = $this->teacherRepository->findClassGroupForTeacher($teacher->getId());
        $groups = $this->clean($groups);

        return $this->addGroupRoot($groups);
    }

    private function clean(array $raw): array
    {
        $unique = [];
        foreach ($raw as $line) {
            foreach ($line as $item) {
                if (!in_array($item, $unique) && null != $item) {
                    $unique[] = $item;
                }
            }
        }

        return $unique;
    }

    public function addGroupRoot(array $groups): array
    {
        $groups[] = $_ENV['THREE_SIXTY_LEARNING_ROOT_TEACHER'];

        return $groups;
    }
}
