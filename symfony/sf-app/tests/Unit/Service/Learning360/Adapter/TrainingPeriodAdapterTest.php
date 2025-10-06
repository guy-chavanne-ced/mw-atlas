<?php

namespace App\tests\Unit\Service\Learning360\Adapter;

use App\Entity\Learning360TrainingPeriod;
use App\Entity\TrainingPeriod;
use App\Service\Learning360\Adapter\TrainingPeriodAdapter;
use PHPUnit\Framework\TestCase;

/**
 * @group l360
 */
class TrainingPeriodAdapterTest extends TestCase
{
    public function testTrainingPeriodAdapter(): void
    {
        $object = new Learning360TrainingPeriod();
        $object->setLearning360Uid('perioduid');

        $trainingPeriod = $this->createMock(TrainingPeriod::class);
        $trainingPeriod->method('getName')->willReturn('Period 1');
        $trainingPeriod->method('getLearning360Object')->willReturn($object);

        $adapter = new TrainingPeriodAdapter($trainingPeriod, 'PARENT ID');

        $_ENV['THREE_SIXTY_LEARNING_ROOT'] = 'root123';

        $this->assertSame('Period 1', $adapter->getGroupName());
        $this->assertSame('PARENT ID', $adapter->getGroupParentId());
        $this->assertSame('perioduid', $adapter->getLearning360Id());
    }
}
