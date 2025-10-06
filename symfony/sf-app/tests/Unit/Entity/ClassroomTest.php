<?php

namespace App\tests\Unit\Entity;

use App\Entity\Igor\Classroom;
use App\Entity\Igor\ClassroomCategory;
use Monolog\Test\TestCase;

class ClassroomTest extends TestCase
{
    public function testIsTrue()
    {
        $classroom = new Classroom();
        $classroom
            ->setIgorUid('123A')
            ->setIgorName('longNameIgor')
            ->setHpRewriteName('rewriteNameHp')
            ->setCapacity(34)
            ->setLevel(5)
            ->setClassroomCategory($classroomCategory = new ClassroomCategory())
            ->setCampus('campus')
            ->setInIgor(true)
            ->setToSync(true)
            ->setError(true)
            ->setCreatedAt(new \DateTime('2023-10-05 08:15:12'))
            ->setUpdatedAt(new \DateTime('2023-10-08 09:48:34'));

        $this->assertTrue($classroom->getIgorUid() === '123A');
        $this->assertTrue($classroom->getIgorName() === 'longNameIgor');
        $this->assertTrue($classroom->getHpRewriteName() === 'rewriteNameHp');
        $this->assertTrue($classroom->getCapacity() === 34);
        $this->assertTrue($classroom->getLevel() === 5);
        $this->assertTrue($classroom->getClassroomCategory() === $classroomCategory);
        $this->assertTrue($classroom->getCampus() === 'campus');
        $this->assertTrue($classroom->isInIgor() === true);
        $this->assertTrue($classroom->isToSync() === true);
        $this->assertTrue($classroom->isError() === true);

        $this->assertTrue(
            $classroom->getCreatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2023-10-05 08:15:12'))->getTimestamp()
        );
        $this->assertTrue(
            $classroom->getUpdatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2023-10-08 09:48:34'))->getTimestamp()
        );
    }

    public function testIsFalse()
    {
        $classroom = new Classroom();
        $classroom
            ->setIgorUid('123A')
            ->setIgorName('longNameIgor')
            ->setHpRewriteName('rewriteNameHp')
            ->setCapacity(34)
            ->setLevel(5)
            ->setClassroomCategory($classroomCategory = new ClassroomCategory())
            ->setCampus('campus')
            ->setInIgor(true)
            ->setToSync(true)
            ->setError(true)
            ->setCreatedAt(new \DateTime('2023-10-05 08:15:12'))
            ->setUpdatedAt(new \DateTime('2023-10-08 09:48:34'));

        $this->assertFalse($classroom->getIgorUid() === 'False_123A');
        $this->assertFalse($classroom->getIgorName() === 'False_longNameIgor');
        $this->assertFalse($classroom->getHpRewriteName() === 'False_rewriteNameHp');
        $this->assertFalse($classroom->getCapacity() === 30);
        $this->assertFalse($classroom->getLevel() === 4);
        $this->assertFalse($classroom->getClassroomCategory() === new ClassroomCategory());
        $this->assertFalse($classroom->getCampus() === 'False_campus');
        $this->assertFalse($classroom->isInIgor() === false);
        $this->assertFalse($classroom->isToSync() === false);
        $this->assertFalse($classroom->isError() === false);
        $this->assertFalse(
            $classroom->getCreatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2001-10-05 08:15:12'))->getTimestamp()
        );
        $this->assertFalse(
            $classroom->getUpdatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2001-10-08 09:48:34'))->getTimestamp()
        );
    }

    public function testIsNew()
    {
        $classroom = new Classroom();
        $this->assertEmpty($classroom->getId());
        $this->assertEmpty($classroom->getIgorUid());
        $this->assertEmpty($classroom->getIgorName());
        $this->assertEmpty($classroom->getHpRewriteName());
        $this->assertEmpty($classroom->getCapacity());
        $this->assertEmpty($classroom->getLevel());
        $this->assertEmpty($classroom->getClassroomCategory());
        $this->assertEmpty($classroom->getCampus());
        $this->assertEmpty($classroom->isInIgor());
        $this->assertEmpty($classroom->isToSync());
        $this->assertEmpty($classroom->isError());
    }
}
