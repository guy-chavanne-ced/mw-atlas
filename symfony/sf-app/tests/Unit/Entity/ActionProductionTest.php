<?php

namespace App\tests\Unit\Entity;

use App\Entity\ActionProduction;
use App\Entity\Igor\Brand;
use App\Entity\TrainingPeriod;
use Monolog\Test\TestCase;

class ActionProductionTest extends TestCase
{
    public function testIsTrue()
    {
        $actionProduction = new ActionProduction();
        $actionProduction
            ->setIgorUid('123A')
            ->setActionProductionCode('AP-123')
            ->setActionProductionGroup('Group A')
            ->setIgorShortName('Short Name Igor')
            ->setIgorLongName('Long Name Igor')
            ->setHpCode('codeHp')
            ->setStartAt(new \DateTimeImmutable('2022-01-01 12:30:43'))
            ->setStopAt(new \DateTimeImmutable('2022-01-01 12:15:34'));

        $this->assertTrue($actionProduction->getIgorUid() === '123A');
        $this->assertTrue($actionProduction->getActionProductionCode() === 'AP-123');
        $this->assertTrue($actionProduction->getActionProductionGroup() === 'Group A');
        $this->assertTrue($actionProduction->getIgorShortName() === 'Short Name Igor');
        $this->assertTrue($actionProduction->getIgorLongName() === 'Long Name Igor');
        $this->assertTrue($actionProduction->getHpCode() === 'codeHp');

        $this->assertTrue(
            $actionProduction->getStartAt()->getTimestamp() ===
            (new \DateTimeImmutable('2022-01-01 12:30:43'))->getTimestamp()
        );
        $this->assertTrue(
            $actionProduction->getStopAt()->getTimestamp() ===
            (new \DateTimeImmutable('2022-01-01 12:15:34'))->getTimestamp()
        );
    }

    public function testIsFalse()
    {
        $actionProduction = new ActionProduction();
        $actionProduction
            ->setIgorUid('123A')
            ->setActionProductionCode('AP-123')
            ->setActionProductionGroup('Group A')
            ->setIgorShortName('Short Name Igor')
            ->setIgorLongName('Long Name Igor')
            ->setHpCode('codeHp')
            ->setStartAt(new \DateTimeImmutable('2022-01-01 12:30:43'))
            ->setStopAt(new \DateTimeImmutable('2022-01-01 12:15:34'))
            ->setTrainingPeriod((new TrainingPeriod())->setBrand(new Brand()));
        ;

        $this->assertFalse($actionProduction->getIgorUid() === 'False_123A');
        $this->assertFalse($actionProduction->getActionProductionCode() === 'False_AP-123');
        $this->assertFalse($actionProduction->getActionProductionGroup() === 'False_Group A');
        $this->assertFalse($actionProduction->getIgorShortName() === 'False_Short Name Igor');
        $this->assertFalse($actionProduction->getIgorLongName() === 'False_Long Name Igor');
        $this->assertFalse($actionProduction->getHpCode() === 'False_codeHp');
        $this->assertFalse($actionProduction->getTrainingPeriod()->getBrand() === new Brand());

        $this->assertFalse(
            $actionProduction->getStartAt()->getTimestamp() ===
            (new \DateTimeImmutable('2000-01-01 12:30:43'))->getTimestamp()
        );
        $this->assertFalse(
            $actionProduction->getStopAt()->getTimestamp() ===
            (new \DateTimeImmutable('2000-01-01 12:15:34'))->getTimestamp()
        );
    }

    public function testIsNew()
    {
        $actionProduction = new ActionProduction();
        $this->assertEmpty($actionProduction->getId());
        $this->assertEmpty($actionProduction->getIgorUid());
        $this->assertEmpty($actionProduction->getActionProductionCode());
        $this->assertEmpty($actionProduction->getActionProductionGroup());
        $this->assertEmpty($actionProduction->getIgorShortName());
        $this->assertEmpty($actionProduction->getIgorLongName());
        $this->assertEmpty($actionProduction->getStartAt());
        $this->assertEmpty($actionProduction->getStopAt());
    }
}
