<?php

namespace App\Service\Converter\ClassGroup;

use App\Repository\Igor\ClassGroupRepository;
use Doctrine\ORM\EntityManagerInterface;

abstract class AbstractClassGroupConverter
{
    protected ?array $classGroups = null;

    abstract public function setClassGroups(): static;

    public function __construct(
        protected readonly ClassGroupRepository $classGroupRepository,
        protected readonly EntityManagerInterface $entityManager,
    ) {
    }
}
