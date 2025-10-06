<?php

namespace App\Service\Converter\ClassGroup;

use App\Entity\Igor\ClassGroup;
use App\Entity\Teacher;
use App\Service\Converter\ConverterException;
use App\Service\Converter\ConverterInterface;

class ClassGroupByIgorUidConverter extends AbstractClassGroupConverter implements ConverterInterface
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

        $igorUid = (string)$value;

        if (isset($this->classGroups[$igorUid])) {
            return $this->entityManager->getReference(ClassGroup::class, $this->classGroups[$igorUid]);
        }

        throw new ConverterException('CANNOT CONVERT CLASS GROUP');
    }

    public function setClassGroups(): static
    {
        $this->classGroups = $this->classGroupRepository->getIgorUids();

        return $this;
    }
}
