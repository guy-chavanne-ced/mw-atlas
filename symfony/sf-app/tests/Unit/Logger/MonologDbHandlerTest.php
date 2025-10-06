<?php

namespace App\tests\Unit\Logger;

use App\Entity\LogDomain;
use App\Enum\ErrorLogDomainEnum;
use App\Logger\Exception\MonologDbException;
use App\Logger\Model\ContractLineModel;
use App\Logger\MonologDbHandler;
use Doctrine\ORM\EntityManagerInterface;
use Monolog\Level;
use Monolog\LogRecord;
use Monolog\Test\TestCase;
use Symfony\Contracts\Translation\TranslatorInterface;

class MonologDbHandlerTest extends TestCase
{
    private EntityManagerInterface $entityManager;
    private TranslatorInterface $translator;

    public function setUp(): void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->translator = $this->createMock(TranslatorInterface::class);
        parent::setUp();
    }

    /**
     * @dataProvider getDataProviderForException
     */
    public function testException(LogRecord $logRecord): void
    {
        $this->expectException(MonologDbException::class);

        $monologDbHandler = new MonologDbHandler(
            $this->entityManager,
            $this->translator
        );

        $reflection = new \ReflectionClass(MonologDbHandler::class);
        $method = $reflection->getMethod('write');
        $method->invoke($monologDbHandler, $logRecord);
    }

    public function getDataProviderForException(): array
    {
        $logRecord1 = new LogRecord(
            datetime: new \DateTimeImmutable('2025-01-01 00:00:00'),
            channel: 'db_monolog',
            level: Level::Info,
            message: 'message'
        );
        $logRecord2 = new LogRecord(
            datetime: new \DateTimeImmutable('2025-01-01 00:00:00'),
            channel: 'db_monolog',
            level: Level::Info,
            message: 'message',
            context: [
                'type'  => 'unknown type',
            ]
        );

        return [
            [$logRecord1],
            [$logRecord2],
        ];
    }

    public function testWrite()
    {
        $persistedEntity = null;

        $this
            ->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->callback(function (LogDomain $entity) use (&$persistedEntity) {
                $persistedEntity = clone $entity;

                return true;
            }));

        $logRecord = new LogRecord(
            datetime: new \DateTimeImmutable('2025-01-01 00:00:00'),
            channel: 'db_monolog',
            level: Level::Info,
            message: 'message',
            context: [
                'type' => ErrorLogDomainEnum::CONTRACT_LINE,
                'extra' => new ContractLineModel(10),
            ],
        );
        $monologDbHandler = new MonologDbHandler($this->entityManager, $this->translator);
        $reflection = new \ReflectionClass($monologDbHandler);
        $method = $reflection->getMethod('write');
        $method->invoke($monologDbHandler, $logRecord);

        $this->assertInstanceOf(LogDomain::class, $persistedEntity);
        $this->assertEquals('message', $persistedEntity->getMessage());
        $this->assertEquals(Level::Info->value, $persistedEntity->getLevel());
        $this->assertEquals(ErrorLogDomainEnum::CONTRACT_LINE->value, $persistedEntity->getType());
    }
}
