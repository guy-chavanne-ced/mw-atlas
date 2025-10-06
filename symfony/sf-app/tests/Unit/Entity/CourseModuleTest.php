<?php

namespace App\tests\Unit\Entity;

use App\Entity\Igor\CourseModule;
use PHPUnit\Framework\TestCase;

class CourseModuleTest extends TestCase
{
    public function testIsTrue()
    {
        $courseModule = new CourseModule();

        // Set properties
        $courseModule
            ->setIgorName('ModuleNameIgor')
            ->setHpUid('UidHp123');

        $this->assertSame('ModuleNameIgor', $courseModule->getIgorName());
        $this->assertSame('UidHp123', $courseModule->getHpUid());
    }

    public function testIsNew()
    {
        $courseModule = new CourseModule();

        $this->assertNull($courseModule->getIgorName());
        $this->assertNull($courseModule->getHpUid());
    }
}
