<?php

namespace App\tests\Unit\Entity;

use App\Entity\Igor\ClassroomCategory;
use PHPUnit\Framework\TestCase;

class ClassroomCategoryTest extends TestCase
{
    public function testIsTrue()
    {
        $classroomCategory = new ClassroomCategory();
        $classroomCategory
            ->setIgorUid('123A')
            ->setIgorName('CategoryName')
            ->setHpRewriteName('hpRewriteName')
            ->setInIgor(true)
            ->setToSync(true)
            ->setError(true)
            ->setCreatedAt(new \DateTime('2023-10-05 08:15:12'))
            ->setUpdatedAt(new \DateTime('2023-10-08 09:48:34'));

        $this->assertTrue('123A' === $classroomCategory->getIgorUid());
        $this->assertTrue('CategoryName' === $classroomCategory->getIgorName());
        $this->assertTrue('hpRewriteName' === $classroomCategory->getHpRewriteName());
        $this->assertTrue($classroomCategory->isInIgor());
        $this->assertTrue($classroomCategory->isToSync());
        $this->assertTrue($classroomCategory->isError());
        $this->assertTrue(
            $classroomCategory->getCreatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2023-10-05 08:15:12'))->getTimestamp()
        );
        $this->assertTrue(
            $classroomCategory->getUpdatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2023-10-08 09:48:34'))->getTimestamp()
        );
    }

    public function testIsFalse()
    {
        $classroomCategory = new ClassroomCategory();
        $classroomCategory
            ->setIgorUid('123A')
            ->setIgorName('CategoryName')
            ->setHpRewriteName('RewriteNameHp')
            ->setInIgor(true)
            ->setToSync(true)
            ->setError(true)
            ->setCreatedAt(new \DateTime('2023-10-05 08:15:12'))
            ->setUpdatedAt(new \DateTime('2023-10-08 09:48:34'));

        $this->assertFalse('False_123A' === $classroomCategory->getIgorUid());
        $this->assertFalse('False_CategoryName' === $classroomCategory->getIgorName());
        $this->assertFalse('False_RewriteNameHp' === $classroomCategory->getHpRewriteName());
        $this->assertFalse($classroomCategory->isInIgor() === false);
        $this->assertFalse($classroomCategory->isToSync() === false);
        $this->assertFalse($classroomCategory->isError() === false);
        $this->assertFalse(
            $classroomCategory->getCreatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2001-10-05 08:15:12'))->getTimestamp()
        );
        $this->assertFalse(
            $classroomCategory->getUpdatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2001-10-08 09:48:34'))->getTimestamp()
        );
    }

    public function testIsNew()
    {
        $classroomCategory = new ClassroomCategory();
        $this->assertNull($classroomCategory->getId());
        $this->assertNull($classroomCategory->getIgorUid());
        $this->assertNull($classroomCategory->getIgorName());
        $this->assertNull($classroomCategory->getHpRewriteName());
        $this->assertFalse($classroomCategory->isInIgor());
        $this->assertNull($classroomCategory->isToSync());
        $this->assertFalse($classroomCategory->isError());
        $this->assertTrue((string)$classroomCategory === 'empty ClassroomCategory');
    }
}
