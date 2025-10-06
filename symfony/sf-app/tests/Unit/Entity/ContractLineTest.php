<?php

namespace App\tests\Unit\Entity;

use App\Entity\ActionProduction;
use App\Entity\Contract;
use App\Entity\ContractLine;
use PHPUnit\Framework\TestCase;

class ContractLineTest extends TestCase
{
    public function testIsTrue()
    {
        $contractLine = new ContractLine();

        $contract = new Contract();
        $ap = new ActionProduction();

        $contractLine
            ->setContract($contract)
            ->setActionProduction($ap);

        $this->assertSame($contract, $contractLine->getContract());
        $this->assertEquals($ap, $contractLine->getActionProduction());
    }

    public function testIsNew()
    {
        $contractLine = new ContractLine();

        $this->assertNull($contractLine->getContract());
        $this->assertNull($contractLine->getActionProduction());
    }
}
