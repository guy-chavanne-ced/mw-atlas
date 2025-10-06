<?php

namespace App\tests\Unit\Service\Ypareo\Converter;

use App\Entity\AccountingEstablishment;
use App\Repository\AccountingEstablishmentRepository;
use App\Service\Converter\ConverterException;
use App\Service\Ypareo\Converter\AccountingEstablishmentConverter;
use Doctrine\ORM\EntityManagerInterface;
use Monolog\Test\TestCase;

class AccountingEstablishmentConverterTest extends TestCase
{
    /**
     * @dataProvider getConvertDataProvider
     */
    public function testConvert(
        AccountingEstablishmentRepository $accountingEstablishmentRepository,
        EntityManagerInterface $entityManager,
        $value,
        $expectedValue,
    ): void {
        $accountingEstablishmentConverter = new AccountingEstablishmentConverter(
            $accountingEstablishmentRepository,
            $entityManager
        );

        $this->assertEquals($expectedValue, $accountingEstablishmentConverter->convert($value));
    }

    public function getConvertDataProvider(): array
    {
        $accountingEstablishmentRepository = $this->getAccountingEstablishmentRepository();
        $entityManager = self::createMock(EntityManagerInterface::class);
        $entityManager->method('getReference')->willReturnCallback(function ($class, $id) {
            $accountingEstablishment = new AccountingEstablishment();
            $reflexion = new \ReflectionClass($accountingEstablishment);
            $property = $reflexion->getProperty('id');
            $property->setValue($accountingEstablishment, (int)$id);

            return $accountingEstablishment;
        });
        $accountingEstablishment1 = new AccountingEstablishment();
        $reflexion = new \ReflectionClass($accountingEstablishment1);
        $property = $reflexion->getProperty('id');
        $property->setValue($accountingEstablishment1, 1);
        $accountingEstablishment2 = new AccountingEstablishment();
        $reflexion = new \ReflectionClass($accountingEstablishment2);
        $property = $reflexion->getProperty('id');
        $property->setValue($accountingEstablishment2, 2);

        return [
            [$accountingEstablishmentRepository, $entityManager, '10', $accountingEstablishment1],
            [$accountingEstablishmentRepository, $entityManager, '20', $accountingEstablishment2],
        ];
    }

    private function getAccountingEstablishmentRepository(): AccountingEstablishmentRepository
    {
        $accountingEstablishmentRepository = $this->createMock(AccountingEstablishmentRepository::class);
        $accountingEstablishmentRepository
            ->method('getYpareoUids')
            ->willReturn([
                '10' => '1',
                '20' => '2',
            ]);

        return $accountingEstablishmentRepository;
    }

    public function testException(): void
    {
        $this->expectException(ConverterException::class);
        $accountingEstablishmentRepository = $this->getAccountingEstablishmentRepository();
        $accountingEstablishmentConverter = new AccountingEstablishmentConverter(
            $accountingEstablishmentRepository,
            self::createMock(EntityManagerInterface::class),
        );

        $accountingEstablishmentConverter->convert('40');
    }
}
