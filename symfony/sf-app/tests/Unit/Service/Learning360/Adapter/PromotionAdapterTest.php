<?php

namespace App\tests\Unit\Service\Learning360\Adapter;

use App\Entity\Hp\Promotion;
use App\Entity\ActionProduction;
use App\Entity\Learning360Promotion;
use App\Entity\Learning360TrainingPeriod;
use App\Entity\TrainingPeriod;
use App\Service\Learning360\Adapter\PromotionAdapter;
use PHPUnit\Framework\TestCase;

/**
 * @group l360
 */
class PromotionAdapterTest extends TestCase
{
    public function testPromotionAdapter(): void
    {
        $object = new Learning360Promotion();
        $object->setLearning360Uid('promoUid');

        $trainingPeriod = $this->createMock(TrainingPeriod::class);
        $trainingPeriod->method('getLearning360Object')->willReturn(new Learning360TrainingPeriod());

        $actionProduction = $this->createMock(ActionProduction::class);
        $actionProduction->method('getTrainingPeriod')->willReturn($trainingPeriod);

        $promotion = $this->createMock(Promotion::class);
        $promotion->method('getIgorName')->willReturn('Promo 2025');
        $promotion->method('getActionProduction')->willReturn($actionProduction);
        $promotion->method('getLearning360Object')->willReturn($object);

        $adapter = new PromotionAdapter($promotion);

        $_ENV['THREE_SIXTY_LEARNING_ROOT'] = 'root123';

        $this->assertSame('Promo 2025', $adapter->getGroupName());
        $this->assertSame(null, $adapter->getGroupParentId());
        $this->assertSame('promoUid', $adapter->getLearning360Id());
    }
}
