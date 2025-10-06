<?php

namespace App\tests\Unit\Service\Learning360\Adapter;

use App\Entity\Learning360School;
use App\Entity\School;
use App\Service\Learning360\Adapter\SchoolAdapter;
use PHPUnit\Framework\TestCase;

/**
 * @group l360
 */
class SchoolAdapterTest extends TestCase
{
    public function testSchoolAdapter(): void
    {
        $object = new Learning360School();
        $object->setLearning360Uid('schooluid');

        $school = $this->createMock(School::class);
        $school->method('getLearning360Object')->willReturn($object);

        $adapter = new SchoolAdapter($school);
        $this->assertSame('schooluid', $adapter->getLearning360Id());
    }
}
