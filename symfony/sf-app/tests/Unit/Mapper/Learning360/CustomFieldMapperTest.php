<?php

namespace App\tests\Unit\Mapper\Learning360;

use App\Enum\Learning360\CustomFieldEnum;
use App\Mapper\Learning360\CustomFieldMapper;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @group l360
 */
class CustomFieldMapperTest extends TestCase
{
    public function testReturnsExpectedId(): void
    {
        $mapper = new CustomFieldMapper();

        $id = $mapper->getId(CustomFieldEnum::CAMPUS);
        $this->assertSame('64e706e02cce011a8d9f70ad', $id);
    }

    public function testThrowsOnInvalidField(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Custom field ID not found");

        $mapper = new CustomFieldMapper([]);
        $mapper->getId(CustomFieldEnum::CAMPUS);
    }
}
