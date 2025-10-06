<?php

namespace App\tests\Unit\Service\Ypareo\Converter;

use App\Entity\Contract;
use App\Repository\ContractRepository;
use App\Service\Converter\ConverterException;
use App\Service\Ypareo\Converter\ContractConverter;
use Doctrine\ORM\EntityManagerInterface;
use Monolog\Test\TestCase;

class ContractConverterTest extends TestCase
{
    /**
     * @dataProvider getConvertDataProvider
     */
    public function testConvert(
        ContractRepository $contractRepository,
        EntityManagerInterface $entityManager,
        $value,
        $expectedValue,
    ): void {
        $contractConverter = new ContractConverter(
            $contractRepository,
            $entityManager
        );

        $this->assertEquals($expectedValue, $contractConverter->convert($value));
    }

    public function getConvertDataProvider(): array
    {
        $contractRepository = $this->getContractRepository();
        $entityManager = self::createMock(EntityManagerInterface::class);
        $entityManager->method('getReference')->willReturnCallback(function ($class, $id) {
            $contract = new Contract();
            $reflexion = new \ReflectionClass($contract);
            $property = $reflexion->getProperty('id');
            $property->setValue($contract, (int)$id);

            return $contract;
        });
        $contract1 = new Contract();
        $reflexion = new \ReflectionClass($contract1);
        $property = $reflexion->getProperty('id');
        $property->setValue($contract1, 1);
        $contract2 = new Contract();
        $reflexion = new \ReflectionClass($contract2);
        $property = $reflexion->getProperty('id');
        $property->setValue($contract2, 2);

        return [
            [$contractRepository, $entityManager, '10', $contract1],
            [$contractRepository, $entityManager, '20', $contract2],
        ];
    }

    private function getContractRepository(): ContractRepository
    {
        $contractRepository = $this->createMock(ContractRepository::class);
        $contractRepository
            ->method('getYpareoUids')
            ->willReturn([
                '10' => '1',
                '20' => '2',
            ]);

        return $contractRepository;
    }

    public function testException(): void
    {
        $this->expectException(ConverterException::class);
        $contractRepository = $this->getContractRepository();
        $contractConverter = new ContractConverter(
            $contractRepository,
            self::createMock(EntityManagerInterface::class),
        );

        $contractConverter->convert('40');
    }
}
