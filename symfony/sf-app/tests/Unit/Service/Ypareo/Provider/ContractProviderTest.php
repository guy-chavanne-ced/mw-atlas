<?php

namespace App\tests\Unit\Service\Ypareo\Provider;

use App\Service\Ypareo\Model\CollectionContractModel;
use App\Service\Ypareo\Model\ContractModel;
use App\Service\Ypareo\Provider\ContractProvider;
use App\Service\Ypareo\Repository\ContractRepository;
use App\Service\Ypareo\YpareoRequester;
use Monolog\Test\TestCase;

class ContractProviderTest extends TestCase
{
    private YpareoRequester $ypareoRequester;
    private ContractRepository $contractRepository;

    public function setUp(): void
    {
        $this->ypareoRequester = $this->createMock(YpareoRequester::class);
        $this->contractRepository = $this->createMock(ContractRepository::class);
    }

    public function testFindAll(): void
    {
        $this->contractRepository->method('findAll')->willReturn('sql query');
        $this->ypareoRequester->method('execute')->willReturn([
            [
                'YPAREO_UID' => '1',
                'TEACHER' => 'TEACHER 1',
                'ACCOUNTING_ESTABLISHMENT' => 'ACCOUNTING ESTABLISHMENT 1',
                'CONTRACT_STATUS' => 'CONTRACT STATUS 1',
                'STANDARD_CONTRACT' => 'STANDARD CONTRACT 1',
                'START_AT' => 'START AT 1',
                'STOP_AT' => 'STOP AT 1',
                'AMENDMENT_CONTRACT_NUMBER' => 'AMENDMENT CONTRACT NUMBER 1',
            ],
            [
                'YPAREO_UID' => '2',
                'TEACHER' => 'TEACHER 2',
                'ACCOUNTING_ESTABLISHMENT' => 'ACCOUNTING ESTABLISHMENT 2',
                'CONTRACT_STATUS' => 'CONTRACT STATUS 2',
                'STANDARD_CONTRACT' => 'STANDARD CONTRACT 2',
                'START_AT' => 'START AT 2',
                'STOP_AT' => 'STOP AT 2',
                'AMENDMENT_CONTRACT_NUMBER' => 'AMENDMENT CONTRACT NUMBER 2',
            ],
        ]);
        $contractProvider = new ContractProvider(
            $this->ypareoRequester,
            $this->contractRepository
        );
        $expectedData = (new CollectionContractModel())
            ->addElement(
                new ContractModel(
                    '1',
                    'TEACHER 1',
                    'ACCOUNTING ESTABLISHMENT 1',
                    'CONTRACT STATUS 1',
                    'STANDARD CONTRACT 1',
                    'START AT 1',
                    'STOP AT 1',
                    'AMENDMENT CONTRACT NUMBER 1',
                )
            )
            ->addElement(
                new ContractModel(
                    '2',
                    'TEACHER 2',
                    'ACCOUNTING ESTABLISHMENT 2',
                    'CONTRACT STATUS 2',
                    'STANDARD CONTRACT 2',
                    'START AT 2',
                    'STOP AT 2',
                    'AMENDMENT CONTRACT NUMBER 2',
                )
            );

        $this->assertEquals($expectedData, $contractProvider->findAll());
    }
}
