<?php

namespace App\tests\Unit\Service\Ypareo\Converter;

use App\Entity\Teacher;
use App\Repository\TeacherRepository;
use App\Service\Converter\ConverterException;
use App\Service\Ypareo\Converter\TeacherConverter;
use Doctrine\ORM\EntityManagerInterface;
use Monolog\Test\TestCase;

class TeacherConverterTest extends TestCase
{
    /**
     * @dataProvider getConvertDataProvider
     */
    public function testConvert(
        TeacherRepository $teacherRepository,
        EntityManagerInterface $entityManager,
        $value,
        $expectedValue,
    ): void {
        $teacherConverter = new TeacherConverter(
            $teacherRepository,
            $entityManager,
        );

        $this->assertEquals($expectedValue, $teacherConverter->convert($value));
    }

    public function getConvertDataProvider(): array
    {
        $teacherRepository = $this->getTeacherRepository();
        $entityManager = self::createMock(EntityManagerInterface::class);
        $entityManager->method('getReference')->willReturnCallback(function ($class, $id) {
            $teacher = new Teacher();
            $reflexion = new \ReflectionClass($teacher);
            $property = $reflexion->getProperty('id');
            $property->setValue($teacher, (int)$id);

            return $teacher;
        });
        $teacher1 = new Teacher();
        $reflexion = new \ReflectionClass($teacher1);
        $property = $reflexion->getProperty('id');
        $property->setValue($teacher1, 1);
        $teacher2 = new Teacher();
        $reflexion = new \ReflectionClass($teacher2);
        $property = $reflexion->getProperty('id');
        $property->setValue($teacher2, 2);

        return [
            [$teacherRepository, $entityManager, '10', $teacher1],
            [$teacherRepository, $entityManager, '20', $teacher2],
        ];
    }

    private function getTeacherRepository(): TeacherRepository
    {
        $teacherRepository = $this->createMock(TeacherRepository::class);
        $teacherRepository
            ->method('getYpareoUids')
            ->willReturn([
                '10' => '1',
                '20' => '2',
            ]);

        return $teacherRepository;
    }

    public function testException(): void
    {
        $this->expectException(ConverterException::class);
        $teacherRepository = $this->getTeacherRepository();
        $teacherConverter = new TeacherConverter(
            $teacherRepository,
            self::createMock(EntityManagerInterface::class),
        );

        $teacherConverter->convert('40');
    }
}
