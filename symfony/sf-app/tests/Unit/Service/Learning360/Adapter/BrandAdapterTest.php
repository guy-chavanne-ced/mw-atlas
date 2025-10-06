<?php

namespace App\tests\Unit\Service\Learning360\Adapter;

use App\Entity\Igor\Brand;
use App\Entity\Learning360Brand;
use App\Service\Learning360\Adapter\BrandAdapter;
use PHPUnit\Framework\TestCase;

/**
 * @group l360
 */
class BrandAdapterTest extends TestCase
{
    public function testBrandAdapter(): void
    {
        $object = new Learning360Brand();
        $object->setLearning360Uid('branduid');

        $brand = $this->createMock(Brand::class);
        $brand->method('getIgorLongName')->willReturn('Brand Long Name');
        $brand->method('getLearning360Object')->willReturn($object);

        $_ENV['THREE_SIXTY_LEARNING_ROOT'] = 'root123';

        $adapter = new BrandAdapter($brand);

        $this->assertSame('Brand Long Name', $adapter->getGroupName());
        $this->assertSame('root123', $adapter->getGroupParentId());
        $this->assertSame('branduid', $adapter->getLearning360Id());
    }
}
