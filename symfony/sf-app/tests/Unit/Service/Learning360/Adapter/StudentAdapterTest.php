<?php

namespace App\tests\Unit\Service\Learning360\Adapter;

use App\Entity\Student;
use App\Entity\Learning360Student;
use App\Enum\Learning360\CustomFieldEnum;
use App\Service\Learning360\Adapter\StudentAdapter;
use PHPUnit\Framework\TestCase;

/**
 * @group l360
 */
class StudentAdapterTest extends TestCase
{
    public function testStudentAdapter(): void
    {
        $object = (new Learning360Student())
            ->setLearning360Uid('uid123');

        $student = (new Student())
            ->setFirstName('Alice')
            ->setName('Dupont')
            ->setProfessionalEmail('alice@example.com')
            ->setIgorUid('igor123')
            ->setCivility('Mme')
            ->setLearning360Object($object)
        ;

        $adapter = new StudentAdapter($student, ['64e6fd6134c90b883a756874'], []);

        $this->assertSame('Alice', $adapter->getFirstName());
        $this->assertSame('Dupont', $adapter->getLastName());
        $this->assertSame('alice@example.com', $adapter->getEmail());
        $this->assertSame('igor123', $adapter->getCustomIdentifier());
        $this->assertSame('uid123', $adapter->getLearning360Id());
        $this->assertSame('learner', $adapter->getLearning360Role());
        $this->assertSame(['64e6fd6134c90b883a756874'], $adapter->getTargetGroupIds());

        $fields = $adapter->getCustomFields();
        $this->assertArrayHasKey(CustomFieldEnum::CIVILITY->value, $fields);
        $this->assertSame('Mme', $fields[CustomFieldEnum::CIVILITY->value]);
    }
}
