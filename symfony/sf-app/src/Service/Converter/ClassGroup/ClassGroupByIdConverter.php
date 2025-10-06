<?php

namespace App\Service\Converter\ClassGroup;

use App\Entity\Igor\ClassGroup;
use App\Entity\Teacher;
use App\Service\Converter\ConverterException;
use App\Service\Converter\ConverterInterface;

class ClassGroupByIdConverter extends AbstractClassGroupConverter implements ConverterInterface
{
    /**
     * @param string $value
     * @param array $options
     * @return Teacher
     * @throws ConverterException
     */
    public function convert(mixed $value, array $options = []): mixed
    {
        if (null === $this->classGroups) {
            $this->setClassGroups();
        }

        $id = (int)$value;

        if (isset($this->classGroups[$id])) {
            return $this->entityManager->getReference(ClassGroup::class, $this->classGroups[$id]);
        }

        throw new ConverterException('CANNOT CONVERT CLASS GROUP');
    }

    public function setClassGroups(): static
    {
        $this->classGroups = $this->classGroupRepository->getIds();

        return $this;
    }
}
