<?php

namespace App\tests\Unit\Service\Ypareo;

use App\Service\Ypareo\YpareoConnection;
use Doctrine\DBAL\Platforms\SQLServerPlatform;
use Monolog\Test\TestCase;

class YpareoConnectionTest extends TestCase
{
    public function testGetInstance(): void
    {
        $ypareoConnection = YpareoConnection::getInstance();
        $this->assertInstanceOf(YpareoConnection::class, $ypareoConnection);
        $this->assertInstanceOf(SQLServerPlatform::class, $ypareoConnection->getDatabasePlatform());
        $this->assertSame('Ypareo', $ypareoConnection->getDriver()->getName());
    }
}
