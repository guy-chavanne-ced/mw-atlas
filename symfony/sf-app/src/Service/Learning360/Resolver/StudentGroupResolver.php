<?php

namespace App\Service\Learning360\Resolver;

use App\Entity\Student;
use App\Repository\StudentRepository;

readonly class StudentGroupResolver
{
    public function __construct(private StudentRepository $repository)
    {
    }

    public function resolve(Student $student): array
    {
        $groups = $this->repository->findValidRegistrationForStudent($student->getId());

        return $this->clean($groups);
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
}
