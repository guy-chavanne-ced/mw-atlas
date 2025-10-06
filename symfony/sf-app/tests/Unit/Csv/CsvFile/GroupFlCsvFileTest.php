<?php

namespace App\tests\Unit\Csv\CsvFile;

use App\Csv\CsvFile\GroupFlCsvFile;
use App\Csv\Mapper\GroupFlMapper;
use App\Csv\Model\GroupFlModel;
use App\Entity\Year;
use App\Enum\GroupFlPeriodCodeEnum;
use App\Repository\YearRepository;
use App\Service\Igor\SqlIgorService;
use Monolog\Test\TestCase;

class GroupFlCsvFileTest extends TestCase
{
    private SqlIgorService $sqlIgorService;
    private YearRepository $yearRepository;
    private GroupFlMapper $groupFlMapper;

    public function setUp(): void
    {
        $this->sqlIgorService = $this->createMock(SqlIgorService::class);
        $this->yearRepository = $this->createMock(YearRepository::class);
        $this->groupFlMapper = $this->createMock(GroupFlMapper::class);
    }

    private function getGroupFlCsvFile(): GroupFlCsvFile
    {
        return new GroupFlCsvFile($this->sqlIgorService, $this->yearRepository, $this->groupFlMapper);
    }

    public function testGetDelimiter(): void
    {
        $groupFlCsvFile = $this->getGroupFlCsvFile();
        $this->assertSame(';', $groupFlCsvFile->getDelimiter());
    }

    public function testGetFilename(): void
    {
        $groupFlCsvFile = $this->getGroupFlCsvFile();
        $this->assertSame('IGORToYPAREO-GroupeFL.csv', $groupFlCsvFile->getFilename());
    }

    public function testGetHeaders(): void
    {
        $groupFlCsvFile = $this->getGroupFlCsvFile();
        $this->assertEquals(
            [
                'ID_Externe',
                'NOM_GROUPE',
                'ABREGE_GROUPE',
                'ETENDU_GROUPE',
                'CODE_FORMATION',
                'CODE_PERIODE',
                'DATE_DEBUT',
                'DATE_FIN',
                'CODE_SITE',
                'EFFECTIF_MAXI',
                'MODULAIRE',
                'CAL_PLANNING',
                'GROUPE_PLANNING',
            ],
            $groupFlCsvFile->getHeaders()
        );
    }

    /**
     * @dataProvider getDataProviderForTransformDataSourceItemToRow
     */
    public function testTransformDataSourceItemToRow(
        SqlIgorService $sqlIgorService,
        YearRepository $yearRepository,
        GroupFlMapper $groupFlMapper,
        Year $previousYear,
        Year $currentYear,
        array $item,
        array $expectedRow
    ): void {
        $groupFlCsvFile = new GroupFlCsvFile($sqlIgorService, $yearRepository, $groupFlMapper);
        $reflexion = new \ReflectionClass($groupFlCsvFile);
        $property = $reflexion->getProperty('previousYear');
        $property->setValue(
            $groupFlCsvFile,
            $previousYear
        );
        $property = $reflexion->getProperty('currentYear');
        $property->setValue(
            $groupFlCsvFile,
            $currentYear
        );

        $this->assertEquals($expectedRow, $groupFlCsvFile->transformDataSourceItemToRow($item));
    }

    public function getDataProviderForTransformDataSourceItemToRow(): array
    {
        $sqlIgorService1 = $this->createMock(SqlIgorService::class);
        $yearRepository1 = $this->createMock(YearRepository::class);
        $groupFlMapper1 = $this->createMock(GroupFlMapper::class);
        $previousYear1 = (new Year())
            ->setStartAt(new \DateTimeImmutable('2024-09-01'))
            ->setStopAt(new \DateTimeImmutable('2025-08-31'));
        $currentYear1 = (new Year())
            ->setStartAt(new \DateTimeImmutable('2025-09-01'))
            ->setStopAt(new \DateTimeImmutable('2026-08-31'));
        $groupFlMapper1->method('convert')->willReturn(new GroupFlModel(
            1,
            'GROUP_SHORT_NAME',
            'GROUP_MIDDLE_NAME',
            'GROUP_LONG_NAME',
            new \DateTimeImmutable('2025-09-01'),
            new \DateTimeImmutable('2026-08-31'),
            50,
            'CODE_SITE',
            'TRAINING_CODE',
            GroupFlPeriodCodeEnum::CURRENT_PERIOD,
        ));
        $item1 = [
            'GROUP_ID' => '1',
            'GROUP_SHORT_NAME' => 'GROUP_SHORT_NAME',
            'GROUP_MIDDLE_NAME' => 'GROUP_MIDDLE_NAME',
            'GROUP_LONG_NAME' => 'GROUP_LONG_NAME',
            'START_AT' => '2025-09-10',
            'STOP_AT' => '2026-07-31',
            'MAX_WORKFORCE' => '50',
            'CODE_SITE' => 'CODE_SITE',
            'TRAINING_CODE' => 'TRAINING_CODE',
        ];
        $expectedRow1 = [
            1,
            'GROUP_SHORT_NAME',
            'GROUP_MIDDLE_NAME',
            'GROUP_LONG_NAME',
            'TRAINING_CODE',
            2,
            '01/09/2025',
            '31/08/2026',
            'CODE_SITE',
            50,
            1,
            null,
            1,
        ];

        $sqlIgorService2 = $this->createMock(SqlIgorService::class);
        $yearRepository2 = $this->createMock(YearRepository::class);
        $groupFlMapper2 = $this->createMock(GroupFlMapper::class);
        $previousYear2 = (new Year())
            ->setStartAt(new \DateTimeImmutable('2024-09-01'))
            ->setStopAt(new \DateTimeImmutable('2025-08-31'));
        $currentYear2 = (new Year())
            ->setStartAt(new \DateTimeImmutable('2025-09-01'))
            ->setStopAt(new \DateTimeImmutable('2026-08-31'));
        $groupFlMapper2->method('convert')->willReturn(new GroupFlModel(
            1,
            'GROUP_SHORT_NAME',
            'GROUP_MIDDLE_NAME',
            'GROUP_LONG_NAME',
            new \DateTimeImmutable('2024-09-01'),
            new \DateTimeImmutable('2026-08-31'),
            50,
            'CODE_SITE',
            'TRAINING_CODE',
            GroupFlPeriodCodeEnum::PREVIOUS_PERIOD,
        ));
        $item2 = [
            'GROUP_ID' => '1',
            'GROUP_SHORT_NAME' => 'GROUP_SHORT_NAME',
            'GROUP_MIDDLE_NAME' => 'GROUP_MIDDLE_NAME',
            'GROUP_LONG_NAME' => 'GROUP_LONG_NAME',
            'START_AT' => '2024-09-10',
            'STOP_AT' => '2026-07-31',
            'MAX_WORKFORCE' => '50',
            'CODE_SITE' => 'CODE_SITE',
            'TRAINING_CODE' => 'TRAINING_CODE',
        ];
        $expectedRow2 = [
            1,
            'GROUP_SHORT_NAME',
            'GROUP_MIDDLE_NAME',
            'GROUP_LONG_NAME',
            'TRAINING_CODE',
            1,
            '01/09/2024',
            '31/08/2026',
            'CODE_SITE',
            50,
            1,
            null,
            1,
        ];

        return [
            [$sqlIgorService1, $yearRepository1, $groupFlMapper1, $previousYear1, $currentYear1, $item1, $expectedRow1],
            [$sqlIgorService2, $yearRepository2, $groupFlMapper2, $previousYear2, $currentYear2, $item2, $expectedRow2],
        ];
    }

    public function testGetDataSources(): void
    {
        $groupFlCsvFile = new GroupFlCsvFile(
            $this->sqlIgorService,
            $this->yearRepository,
            $this->groupFlMapper
        );
        $this->yearRepository->method('findOneBy')->willReturnOnConsecutiveCalls(
            (new Year())
                ->setStartAt(new \DateTimeImmutable('2024-09-01'))
                ->setStopAt(new \DateTimeImmutable('2025-08-31')),
            (new Year())
                ->setStartAt(new \DateTimeImmutable('2025-09-01'))
                ->setStopAt(new \DateTimeImmutable('2026-08-31')),
        );
        $data = [
            [
                'GROUP_ID' => 'GROUP_ID1',
                'GROUP_SHORT_NAME' => 'GROUP_SHORT_NAME1',
                'GROUP_MIDDLE_NAME' => 'GROUP_MIDDLE_NAME1',
                'GROUP_LONG_NAME' => 'GROUP_LONG_NAME1',
                'START_AT' => '2024-09-10',
                'STOP_AT' => '2025-08-31',
                'MAX_WORKFORCE' => '50',
                'CODE_SITE' => 'CODE_SITE1',
                'TRAINING_CODE' => 'TRAINING_CODE1',
            ],
            [
                'GROUP_ID' => 'GROUP_ID1',
                'GROUP_SHORT_NAME' => 'GROUP_SHORT_NAME1',
                'GROUP_MIDDLE_NAME' => 'GROUP_MIDDLE_NAME1',
                'GROUP_LONG_NAME' => 'GROUP_LONG_NAME1',
                'START_AT' => '2024-09-10',
                'STOP_AT' => '2025-08-31',
                'MAX_WORKFORCE' => '50',
                'CODE_SITE' => 'CODE_SITE1',
                'TRAINING_CODE' => 'TRAINING_CODE1',
            ],
        ];
        $this->sqlIgorService->method('getGroupFlDataSources')->willReturn($data);
        $expectedData = $data;

        $this->assertEquals($expectedData, $groupFlCsvFile->getDataSources([
            'previousYear' => '2425',
            'currentYear' => '2526',
        ]));
    }
}
