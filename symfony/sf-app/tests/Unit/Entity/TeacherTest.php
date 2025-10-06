<?php

namespace App\tests\Unit\Entity;

use App\Entity\Contract;
use App\Entity\Igor\Course;
use App\Entity\Teacher;
use PHPUnit\Framework\TestCase;

class TeacherTest extends TestCase
{
    public function testIsTrue()
    {
        $teacher = new Teacher();

        $teacher
            ->setStatus('Status')
            ->setBrand('Brand')
            ->setCampus('Campus');

        $teacher->getContracts()->add(new Contract());
        $teacher->getContracts()->add(new Contract());

        $teacher->getCourses()->add(new Course());
        $teacher->getCourses()->add(new Course());

        $this->assertSame('Status', $teacher->getStatus());
        $this->assertSame('Brand', $teacher->getBrand());
        $this->assertSame('Campus', $teacher->getCampus());

        $this->assertCount(2, $teacher->getContracts());
        $this->assertCount(2, $teacher->getCourses());
    }

    public function testIsNew()
    {
        $teacher = new Teacher();

        $this->assertNull($teacher->getStatus());
        $this->assertNull($teacher->getBrand());
        $this->assertNull($teacher->getCampus());
        $this->assertCount(0, $teacher->getContracts());
        $this->assertCount(0, $teacher->getCourses());
        $this->assertSame([], $teacher->getAccountingEstablishments());
    }
}
