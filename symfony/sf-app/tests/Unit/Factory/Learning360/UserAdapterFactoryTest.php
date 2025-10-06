<?php

namespace App\tests\Unit\Factory\Learning360;

use App\Entity\Student;
use App\Entity\Teacher;
use App\Factory\Learning360\UserAdapterFactory;
use App\Repository\StudentRepository;
use App\Repository\TeacherRepository;
use App\Service\Learning360\Adapter\StudentAdapter;
use App\Service\Learning360\Adapter\TeacherAdapter;
use App\Service\Learning360\Resolver\StudentCustomFieldsResolver;
use App\Service\Learning360\Resolver\StudentGroupResolver;
use App\Service\Learning360\Resolver\TeacherCustomFieldsResolver;
use App\Service\Learning360\Resolver\TeacherGroupResolver;
use LogicException;
use PHPUnit\Framework\TestCase;

/**
 * @group l360
 */
class UserAdapterFactoryTest extends TestCase
{
    public function testReturnsStudentAdapter(): void
    {
        $studentRepository = $this->createMock(StudentRepository::class);
        $studentRepository->method('findValidRegistrationForStudent')->willReturn([]);
        $studentCustomFieldsResolver = $this->createMock(StudentCustomFieldsResolver::class);
        $studentCustomFieldsResolver->method('resolve')->willReturn([
            'startDate' => '2019-01-01',
            'endDate' => '2019-01-31',
            'brand' => 'BRAND NAME',
        ]);
        $factory = new UserAdapterFactory(
            new StudentGroupResolver($studentRepository),
            new TeacherGroupResolver($this->createMock(TeacherRepository::class)),
            $studentCustomFieldsResolver,
            $this->createMock(TeacherCustomFieldsResolver::class),
        );

        $student = $this->createMock(Student::class);

        $adapter = $factory->createAdapter($student);
        $this->assertInstanceOf(StudentAdapter::class, $adapter);
    }

    public function testReturnsTeacherAdapter(): void
    {
        $teacherRepository = $this->createMock(TeacherRepository::class);
        $teacherRepository->method('findClassGroupForTeacher')->willReturn([]);
        $factory = new UserAdapterFactory(
            new StudentGroupResolver($this->createMock(StudentRepository::class)),
            new TeacherGroupResolver($teacherRepository),
            $this->createMock(StudentCustomFieldsResolver::class),
            $this->createMock(TeacherCustomFieldsResolver::class),
        );
        $teacher = $this->createMock(Teacher::class);

        $adapter = $factory->createAdapter($teacher);
        $this->assertInstanceOf(TeacherAdapter::class, $adapter);
    }

    public function testThrowsExceptionOnUnsupportedType(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage("Unsupported user type");

        $factory = new UserAdapterFactory(
            new StudentGroupResolver($this->createMock(StudentRepository::class)),
            new TeacherGroupResolver($this->createMock(TeacherRepository::class)),
            $this->createMock(StudentCustomFieldsResolver::class),
            $this->createMock(TeacherCustomFieldsResolver::class),
        );
        $factory->createAdapter(new \stdClass());
    }
}
