<?php

namespace App\Service\Ypareo\Converter;

use App\Entity\Teacher;
use App\Repository\TeacherRepository;
use App\Service\Converter\ConverterException;
use App\Service\Converter\ConverterInterface;
use Doctrine\ORM\EntityManagerInterface;

class TeacherConverter implements ConverterInterface
{
    private ?array $teachers = null;

    public function __construct(
        private readonly TeacherRepository $teacherRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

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

        $ypareoUid = (int) $value;

        if (isset($this->teachers[$ypareoUid])) {
            return $this->entityManager->getReference(Teacher::class, $this->teachers[$ypareoUid]);
        }

        throw new ConverterException('CANNOT CONVERT TEACHER');
    }

    private function setTeachers(): static
    {
        $this->teachers = $this->teacherRepository->getYpareoUids();

        return $this;
    }
}
