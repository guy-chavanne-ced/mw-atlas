<?php

namespace App\Factory\Learning360;

use App\Entity\Student;
use App\Entity\Teacher;
use App\Interface\Learning360\UserAdapterInterface;
use App\Service\Learning360\Adapter\StudentAdapter;
use App\Service\Learning360\Adapter\TeacherAdapter;
use App\Service\Learning360\Resolver\StudentCustomFieldsResolver;
use App\Service\Learning360\Resolver\StudentGroupResolver;
use App\Service\Learning360\Resolver\TeacherCustomFieldsResolver;
use App\Service\Learning360\Resolver\TeacherGroupResolver;

readonly class UserAdapterFactory
{
    public function __construct(
        private StudentGroupResolver $studentGroupResolver,
        private TeacherGroupResolver $teacherGroupResolver,
        private StudentCustomFieldsResolver $studentCustomFieldsResolver,
        private TeacherCustomFieldsResolver $teacherCustomFieldsResolver,
    ) {
    }

    public function createAdapter(object $entity): UserAdapterInterface
    {
        return match (true) {
            $entity instanceof Student => new StudentAdapter(
                $entity,
                $this->studentGroupResolver->resolve($entity),
                $this->studentCustomFieldsResolver->resolve($entity)
            ),
            $entity instanceof Teacher => new TeacherAdapter(
                $entity,
                $this->teacherGroupResolver->resolve($entity),
                $this->teacherCustomFieldsResolver->resolve($entity)
            ),
            default => throw new \LogicException("Unsupported user type"),
        };
    }
}
