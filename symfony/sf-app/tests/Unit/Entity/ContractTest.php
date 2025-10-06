<?php

namespace App\tests\Unit\Entity;

use App\Entity\AccountingEstablishment;
use App\Entity\Contract;
use App\Entity\ContractLine;
use App\Entity\ContractStatus;
use App\Entity\StandardContract;
use App\Entity\Teacher;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;

class ContractTest extends TestCase
{
    public function testIsTrue()
    {
        $contract = new Contract();

        $contract
            ->setModelTeacherId('123A')
            ->setStartAt(new \DateTimeImmutable('2023-01-01 08:00:00'))
            ->setStopAt(new \DateTimeImmutable('2023-12-31 17:00:00'))
            ->setContractStatus(new ContractStatus())
            ->setAmendmentContractNumber('67890')
            ->setAccountingEstablishment((new AccountingEstablishment())->setName('ETAB123'))
            ->setStandardContract((new StandardContract())->setLabel('Type1'))
            ->setTeacher($teacher = new Teacher())
            ->setYpareoUid('12345');

        $lines = new ArrayCollection();
        $lines->add($line1 = new ContractLine());
        $lines->add($line2 = new ContractLine());

        $contract->setContractLines($lines);

        $this->assertTrue('123A' === $contract->getModelTeacherId());
        $this->assertTrue($contract->getStartAt()->format('Y-m-d H:i:s') === '2023-01-01 08:00:00');
        $this->assertTrue($contract->getStopAt()->format('Y-m-d H:i:s') === '2023-12-31 17:00:00');
        $this->assertInstanceOf(ContractStatus::class, $contract->getContractStatus());
        $this->assertTrue('12345' === $contract->getYpareoUid());
        $this->assertTrue('67890' === $contract->getAmendmentContractNumber());
        $this->assertTrue('ETAB123' === $contract->getAccountingEstablishment()->getName());
        $this->assertTrue('Type1' === $contract->getStandardContract()?->getLabel());
        $this->assertTrue($teacher === $contract->getTeacher());
        $this->assertTrue($lines === $contract->getContractLines());
    }

    public function testIsFalse()
    {
        $contract = new Contract();

        $contract
            ->setModelTeacherId('123A')
            ->setStartAt(new \DateTimeImmutable('2023-01-01 08:00:00'))
            ->setStopAt(new \DateTimeImmutable('2023-12-31 17:00:00'))
            ->setYpareoUid('12345')
            ->setAmendmentContractNumber('67890')
            ->setAccountingEstablishment((new AccountingEstablishment())->setName('ETAB123'))
            ->setStandardContract((new StandardContract())->setLabel('Type1'));

        $this->assertFalse('False_123A' === $contract->getModelTeacherId());
        $this->assertFalse('2023-01-01 12:00:00' === $contract->getStartAt()->format('Y-m-d H:i:s'));
        $this->assertFalse('2023-12-31 12:00:00' === $contract->getStopAt()->format('Y-m-d H:i:s'));
        $this->assertFalse('54321' === $contract->getYpareoUid());
        $this->assertFalse('09876' === $contract->getAmendmentContractNumber());
        $this->assertFalse('ETAB321' === $contract->getAccountingEstablishment()->getName());
        $this->assertFalse('Type2' === $contract->getStandardContract()?->getLabel());
    }

    public function testIsNew()
    {
        $contract = new Contract();

        $this->assertEmpty($contract->getId());
        $this->assertEmpty($contract->getModelTeacherId());
        $this->assertEmpty($contract->getStartAt());
        $this->assertEmpty($contract->getStopAt());
        $this->assertEmpty($contract->getContractStatus());
        $this->assertEmpty($contract->getYpareoUid());
        $this->assertEmpty($contract->getAmendmentContractNumber());
        $this->assertEmpty($contract->getAccountingEstablishment());
        $this->assertEmpty($contract->getStandardContract()?->getLabel());
        $this->assertEmpty($contract->getContractLines());
    }
}
