<?php

namespace App\tests\Unit\Entity;

use App\Entity\Igor\Brand;
use Monolog\Test\TestCase;

class BrandTest extends TestCase
{
    public function testIsTrue()
    {
        $brand = new Brand();
        $brand
            ->setIgorUid('123A')
            ->setIgorLongName('longNameIgor')
            ->setHpRewriteName('rewriteNameHp')
            ->setIgorShortName('shortNameIgor')
            ->setIgorUpdatedAt(new \DateTimeImmutable('2022-01-01 12:30:43'))
            ->setIgorCreatedAt(new \DateTimeImmutable('2022-01-01 12:15:34'))
            ->setCreatedAt(new \DateTime('2023-10-05 08:15:12'))
            ->setUpdatedAt(new \DateTime('2023-10-08 09:48:34'));

        $this->assertTrue($brand->getIgorUid() === '123A');
        $this->assertTrue($brand->getIgorLongName() === 'longNameIgor');
        $this->assertTrue($brand->getHpRewriteName() === 'rewriteNameHp');
        $this->assertTrue($brand->getIgorShortName() === 'shortNameIgor');
        $this->assertTrue(
            $brand->getIgorUpdatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2022-01-01 12:30:43'))->getTimestamp()
        );
        $this->assertTrue(
            $brand->getIgorCreatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2022-01-01 12:15:34'))->getTimestamp()
        );
        $this->assertTrue(
            $brand->getCreatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2023-10-05 08:15:12'))->getTimestamp()
        );
        $this->assertTrue(
            $brand->getUpdatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2023-10-08 09:48:34'))->getTimestamp()
        );
    }

    public function testIsFalse()
    {
        $brand = new Brand();
        $brand
            ->setIgorUid('123A')
            ->setIgorLongName('longNameIgor')
            ->setHpRewriteName('rewriteNameHp')
            ->setIgorShortName('shortNameIgor')
            ->setIgorUpdatedAt(new \DateTimeImmutable('2022-01-01 12:30:43'))
            ->setIgorCreatedAt(new \DateTimeImmutable('2022-01-01 12:15:34'))
            ->setCreatedAt(new \DateTime('2023-10-05 08:15:12'))
            ->setUpdatedAt(new \DateTime('2023-10-08 09:48:34'));

        $this->assertFalse($brand->getIgorUid() === 'False_123A');
        $this->assertFalse($brand->getIgorLongName() === 'False_longNameIgor');
        $this->assertFalse($brand->getHpRewriteName() === 'False_rewriteNameHp');
        $this->assertFalse($brand->getIgorShortName() === 'False_shortNameIgor');
        $this->assertFalse(
            $brand->getIgorUpdatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2000-01-01 12:30:43'))->getTimestamp()
        );
        $this->assertFalse(
            $brand->getIgorCreatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2000-01-01 12:15:34'))->getTimestamp()
        );
        $this->assertFalse(
            $brand->getCreatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2001-10-05 08:15:12'))->getTimestamp()
        );
        $this->assertFalse(
            $brand->getUpdatedAt()->getTimestamp() ===
            (new \DateTimeImmutable('2001-10-08 09:48:34'))->getTimestamp()
        );
    }

    public function testIsNew()
    {
        $brand = new Brand();
        $this->assertEmpty($brand->getId());
        $this->assertEmpty($brand->getIgorUid());
        $this->assertEmpty($brand->getIgorLongName());
        $this->assertEmpty($brand->getHpRewriteName());
        $this->assertEmpty($brand->getIgorShortName());
        $this->assertEmpty($brand->getIgorUpdatedAt());
        $this->assertEmpty($brand->getIgorCreatedAt());
        $this->assertEmpty($brand->getCreatedAt());
        $this->assertEmpty($brand->getUpdatedAt());
        $this->assertTrue((string)$brand === 'empty Brand');
    }

    public function testToString()
    {
        $brand = new Brand();
        $this->assertTrue((string)$brand === 'empty Brand');
        $brand->setIgorLongName('IgorLongName');
        $this->assertTrue((string)$brand === $brand->getIgorLongName());
    }

    public function toS(): string
    {
        return 'test Brand Class';
    }
}
