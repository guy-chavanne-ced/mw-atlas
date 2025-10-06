<?php

namespace App\tests\Unit\Service\Ypareo\Converter;

use App\Entity\CourseType;
use App\Repository\CourseTypeRepository;
use App\Service\Converter\ConverterException;
use App\Service\Ypareo\Converter\CourseTypeConverter;
use Doctrine\ORM\EntityManagerInterface;
use Monolog\Test\TestCase;

class CourseTypeConverterTest extends TestCase
{
    /**
     * @dataProvider getConvertDataProvider
     */
    public function testConvert(
        CourseTypeRepository $courseTypeRepository,
        EntityManagerInterface $entityManager,
        $value,
        $expectedValue,
    ): void {
        $courseTypeConverter = new CourseTypeConverter(
            $courseTypeRepository,
            $entityManager
        );

        $this->assertEquals($expectedValue, $courseTypeConverter->convert($value));
    }

    public function getConvertDataProvider(): array
    {
        $courseTypeRepository = $this->getCourseTypeRepository();
        $entityManager = self::createMock(EntityManagerInterface::class);
        $entityManager->method('getReference')->willReturnCallback(function ($class, $id) {
            $courseType = new CourseType();
            $reflexion = new \ReflectionClass($courseType);
            $property = $reflexion->getProperty('id');
            $property->setValue($courseType, (int)$id);

            return $courseType;
        });
        $courseType1 = new CourseType();
        $reflexion = new \ReflectionClass($courseType1);
        $property = $reflexion->getProperty('id');
        $property->setValue($courseType1, 1);
        $courseType2 = new CourseType();
        $reflexion = new \ReflectionClass($courseType2);
        $property = $reflexion->getProperty('id');
        $property->setValue($courseType2, 2);

        return [
            [$courseTypeRepository, $entityManager, '10', $courseType1],
            [$courseTypeRepository, $entityManager, '20', $courseType2],
        ];
    }

    private function getCourseTypeRepository(): CourseTypeRepository
    {
        $courseTypeRepository = $this->createMock(CourseTypeRepository::class);
        $courseTypeRepository
            ->method('getYpareoUids')
            ->willReturn([
                '10' => '1',
                '20' => '2',
            ]);

        return $courseTypeRepository;
    }

    public function testException(): void
    {
        $this->expectException(ConverterException::class);
        $courseTypeRepository = $this->getCourseTypeRepository();
        $courseTypeConverter = new CourseTypeConverter(
            $courseTypeRepository,
            self::createMock(EntityManagerInterface::class),
        );

        $courseTypeConverter->convert('40');
    }
}
