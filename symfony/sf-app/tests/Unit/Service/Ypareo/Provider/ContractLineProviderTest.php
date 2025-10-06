<?php

namespace App\tests\Unit\Service\Ypareo\Provider;

use App\Service\Ypareo\Model\CollectionContractLineModel;
use App\Service\Ypareo\Model\ContractLineModel;
use App\Service\Ypareo\Provider\ContractLineProvider;
use App\Service\Ypareo\Repository\ContractLineRepository;
use App\Service\Ypareo\YpareoRequester;
use Monolog\Test\TestCase;

class ContractLineProviderTest extends TestCase
{
    private YpareoRequester $ypareoRequester;
    private ContractLineRepository $contractLineRepository;

    public function setUp(): void
    {
        $this->ypareoRequester = $this->createMock(YpareoRequester::class);
        $this->contractLineRepository = $this->createMock(ContractLineRepository::class);
    }

    public function testFindAll(): void
    {
        $this->contractLineRepository->method('findAll')->willReturn('sql query');
        $this->ypareoRequester->method('execute')->willReturn([
            [
                'YPAREO_UID' => '1',
                'CONTRACT' => 'CONTRACT 1',
                'ACTION_PRODUCTION' => 'ACTION PRODUCTION 1',
                'COURSE_TYPE' => 'COURSE TYPE 1',
                'COST' => 'COST 1',
            ],
            [
                'YPAREO_UID' => '2',
                'CONTRACT' => 'CONTRACT 2',
                'ACTION_PRODUCTION' => 'ACTION PRODUCTION 2',
                'COURSE_TYPE' => 'COURSE TYPE 2',
                'COST' => 'COST 2',
            ],
        ]);
        $contractLineProvider = new ContractLineProvider(
            $this->ypareoRequester,
            $this->contractLineRepository
        );
        $expectedData = (new CollectionContractLineModel())
            ->addElement(
                new ContractLineModel(
                    '1',
                    'CONTRACT 1',
                    'ACTION PRODUCTION 1',
                    'COURSE TYPE 1',
                    'COST 1',
                )
            )
            ->addElement(
                new ContractLineModel(
                    '2',
                    'CONTRACT 2',
                    'ACTION PRODUCTION 2',
                    'COURSE TYPE 2',
                    'COST 2',
                )
            );

        $this->assertEquals($expectedData, $contractLineProvider->findAll());
    }
}
