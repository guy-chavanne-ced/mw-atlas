<?php

namespace App\tests\Unit\Service\Ypareo\Provider;

use App\Service\Ypareo\Model\CollectionStandardContractModel;
use App\Service\Ypareo\Model\StandardContractModel;
use App\Service\Ypareo\Provider\StandardContractProvider;
use App\Service\Ypareo\Repository\StandardContractRepository;
use App\Service\Ypareo\YpareoRequester;
use Monolog\Test\TestCase;

class StandardContractProviderTest extends TestCase
{
    private YpareoRequester $ypareoRequester;
    private StandardContractRepository $standardContractRepository;

    public function setUp(): void
    {
        $this->ypareoRequester = $this->createMock(YpareoRequester::class);
        $this->standardContractRepository = $this->createMock(StandardContractRepository::class);
    }

    public function testFindAll(): void
    {
        $this->standardContractRepository->method('findAll')->willReturn('sql query');
        $this->ypareoRequester->method('execute')->willReturn([
            [
                'CODE_TYPE_MISSION' => '1',
                'NOM_TYPE_MISSION' => 'CDI',
            ],
            [
                'CODE_TYPE_MISSION' => '2',
                'NOM_TYPE_MISSION' => 'CDD',
            ],
        ]);
        $standardContractProvider = new StandardContractProvider(
            $this->ypareoRequester,
            $this->standardContractRepository
        );
        $expectedData = (new CollectionStandardContractModel())
            ->addElement(
                new StandardContractModel(
                    '1',
                    'CDI',
                    true,
                )
            )
            ->addElement(
                new StandardContractModel(
                    '2',
                    'CDD',
                    true,
                )
            );

        $this->assertEquals($expectedData, $standardContractProvider->findAll());
    }
}
