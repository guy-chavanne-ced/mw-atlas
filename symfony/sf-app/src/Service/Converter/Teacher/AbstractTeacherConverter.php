<?php

namespace App\Service\Converter\Teacher;

use App\Repository\TeacherRepository;
use Doctrine\ORM\EntityManagerInterface;

abstract class AbstractTeacherConverter
{
    protected ?array $teachers = null;

    abstract public function setTeachers(): static;

    public function __construct(
        protected readonly TeacherRepository $teacherRepository,
        protected readonly EntityManagerInterface $entityManager,
    ) {
    }
}
