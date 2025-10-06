<?php

namespace App\Service\Ypareo\Converter;

use App\Entity\CourseType;
use App\Repository\CourseTypeRepository;
use App\Service\Converter\ConverterException;
use App\Service\Converter\ConverterInterface;
use Doctrine\ORM\EntityManagerInterface;

class CourseTypeConverter implements ConverterInterface
{
    private ?array $courseTypes = null;

    public function __construct(
        private readonly CourseTypeRepository $courseTypeRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @param string $value
     * @param array $options
     * @return CourseType
     * @throws ConverterException
     */
    public function convert(mixed $value, array $options = []): mixed
    {
        if (null === $this->courseTypes) {
            $this->setCourseTypes();
        }

        $ypareoUid = (int) $value;

        if (isset($this->courseTypes[$ypareoUid])) {
            return $this->entityManager->getReference(CourseType::class, $this->courseTypes[$ypareoUid]);
        }

        throw new ConverterException('CANNOT CONVERT COURSE TYPE');
    }

    private function setCourseTypes(): static
    {
        $this->courseTypes = $this->courseTypeRepository->getYpareoUids();

        return $this;
    }
}
