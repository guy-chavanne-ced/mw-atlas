<?php

namespace App\Service\Converter\Teacher;

use App\Entity\Teacher;
use App\Service\Converter\ConverterException;
use App\Service\Converter\ConverterInterface;

class TeacherByIgorUidConverter extends AbstractTeacherConverter implements ConverterInterface
{
    /**
     * @param string $value
     * @param array $options
     * @return Teacher
     * @throws ConverterException
     */
    public function convert(mixed $value, array $options = []): mixed
    {
        if (null === $this->teachers) {
            $this->setTeachers();
        }

        $igorUid = (string)$value;

        if (isset($this->teachers[$igorUid])) {
            return $this->entityManager->getReference(Teacher::class, $this->teachers[$igorUid]);
        }

        throw new ConverterException('CANNOT CONVERT TEACHER');
    }

    public function setTeachers(): static
    {
        $this->teachers = $this->teacherRepository->getIgorUids();

        return $this;
    }
}
