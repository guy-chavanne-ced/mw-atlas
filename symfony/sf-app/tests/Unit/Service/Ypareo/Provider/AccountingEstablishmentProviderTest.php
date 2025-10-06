<?php

namespace App\tests\Unit\Service\Ypareo\Provider;

use App\Service\Ypareo\Model\AccountingEstablishmentModel;
use App\Service\Ypareo\Model\CollectionAccountingEstablishmentModel;
use App\Service\Ypareo\Provider\AccountingEstablishmentProvider;
use App\Service\Ypareo\Repository\AccountingEstablishmentRepository;
use App\Service\Ypareo\YpareoRequester;
use Monolog\Test\TestCase;

class AccountingEstablishmentProviderTest extends TestCase
{
    private YpareoRequester $ypareoRequester;
    private AccountingEstablishmentRepository $accountingEstablishmentRepository;

    public function setUp(): void
    {
        $this->ypareoRequester = $this->createMock(YpareoRequester::class);
        $this->accountingEstablishmentRepository = $this->createMock(AccountingEstablishmentRepository::class);
    }

    public function testGetYpareoAccountingEstablishmentsForUpdateYpareoUid(): void
    {
        $this->accountingEstablishmentRepository
            ->method('getIgorAndYpareoAccountingEstablishmentIds')
            ->willReturn('sql query');
        $this->ypareoRequester->method('execute')->willReturn([
            [
                'IGOR_UID' => '1',
                'YPAREO_UID' => '10',
            ],
            [
                'IGOR_UID' => '2',
                'YPAREO_UID' => '20',
            ],
        ]);
        $accountingEstablishmentProvider = new AccountingEstablishmentProvider(
            $this->ypareoRequester,
            $this->accountingEstablishmentRepository
        );
        $expectedData = (new CollectionAccountingEstablishmentModel())
            ->addElement(new AccountingEstablishmentModel('1', '10'))
            ->addElement(new AccountingEstablishmentModel('2', '20'));

        $this->assertEquals(
            $expectedData,
            $accountingEstablishmentProvider->getYpareoAccountingEstablishmentsForUpdateYpareoUid()
        );
    }

    public function testFindAll(): void
    {
        $this->accountingEstablishmentRepository->method('findAll')->willReturn('sql query');
        $this->ypareoRequester->method('execute')->willReturn([
            [
                'IGOR_UID' => '1',
                'YPAREO_UID' => '10',
                'NOM_SITE' => 'NOM SITE 1',
            ],
            [
                'IGOR_UID' => '2',
                'YPAREO_UID' => '20',
                'NOM_SITE' => 'NOM SITE 2',
            ],
        ]);
        $accountingEstablishmentProvider = new AccountingEstablishmentProvider(
            $this->ypareoRequester,
            $this->accountingEstablishmentRepository
        );
        $expectedData = (new CollectionAccountingEstablishmentModel())
            ->addElement(
                new AccountingEstablishmentModel(
                    '1',
                    '10',
                    'NOM SITE 1',
                )
            )
            ->addElement(
                new AccountingEstablishmentModel(
                    '2',
                    '20',
                    'NOM SITE 2',
                )
            );

        $this->assertEquals($expectedData, $accountingEstablishmentProvider->findAll());
    }
}
