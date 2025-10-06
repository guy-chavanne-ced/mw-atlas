<?php

namespace App\tests\Unit\Service\Learning360\Adapter;

use App\Entity\Teacher;
use App\Entity\Learning360Teacher;
use App\Enum\Learning360\CustomFieldEnum;
use App\Service\Learning360\Adapter\TeacherAdapter;
use PHPUnit\Framework\TestCase;

/**
 * @group l360
 */
class TeacherAdapterTest extends TestCase
{
    public function testTeacherAdapter(): void
    {
        $object = new Learning360Teacher();
        $object->setLearning360Uid('uid456');

        $teacher = (new Teacher())
            ->setName('Jean Prof')
            ->setProfessionalEmail('jean@example.com')
            ->setFirstName('Jean')
            ->setName('Prof')
            ->setIgorUid('igor999')
            ->setCivility('Mr')
            ->setLearning360Object($object);

        $adapter = new TeacherAdapter($teacher, ['64e6fd6134c90b883a756874'], null);

        $this->assertSame('Jean', $adapter->getFirstName());
        $this->assertSame('Prof', $adapter->getLastName());
        $this->assertSame('jean@example.com', $adapter->getEmail());
        $this->assertSame('igor999', $adapter->getCustomIdentifier());
        $this->assertSame('uid456', $adapter->getLearning360Id());
        $this->assertSame('author', $adapter->getLearning360Role());
        $this->assertSame(['64e6fd6134c90b883a756874'], $adapter->getTargetGroupIds());

        $fields = $adapter->getCustomFields();
        $this->assertArrayHasKey(CustomFieldEnum::CIVILITY->value, $fields);
        $this->assertSame('Mr', $fields[CustomFieldEnum::CIVILITY->value]);
    }
}
