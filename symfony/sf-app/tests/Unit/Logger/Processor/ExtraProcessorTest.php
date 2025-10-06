<?php

namespace App\tests\Unit\Logger\Processor;

use App\Logger\Exception\MonologDbException;
use App\Logger\Model\ContractLineModel;
use App\Logger\Processor\ExtraProcessor;
use Monolog\Level;
use Monolog\LogRecord;
use Monolog\Test\TestCase;
use Symfony\Contracts\Translation\TranslatorInterface;

class ExtraProcessorTest extends TestCase
{
    private TranslatorInterface $translator;

    public function setUp(): void
    {
        $this->translator = $this->createMock(TranslatorInterface::class);
        parent::setUp();
    }

    public function testException(): void
    {
        $this->expectException(MonologDbException::class);
        $logRecord = new LogRecord(
            datetime: new \DateTimeImmutable('2025-01-01 00:00:00'),
            channel: 'db_monolog',
            level: Level::Info,
            message: 'message',
            context: [
                'extra'  => 'unknown extra',
            ]
        );

        $extraProcessor = new ExtraProcessor($this->translator);
        $extraProcessor($logRecord);
    }

    public function testInvoke(): void
    {
        $logRecord = new LogRecord(
            datetime: new \DateTimeImmutable('2025-01-01 00:00:00'),
            channel: 'db_monolog',
            level: Level::Info,
            message: 'message',
            context: [
                'extra'  => new ContractLineModel(10),
            ]
        );

        $extraProcessor = new ExtraProcessor($this->translator);
        $extraProcessor($logRecord);

        $this->assertEquals(['courseId = 10'], $logRecord->offsetGet('extra'));
    }
}
