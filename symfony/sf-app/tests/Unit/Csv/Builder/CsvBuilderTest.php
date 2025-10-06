<?php

namespace App\tests\Unit\Csv\Builder;

use App\Csv\Builder\CsvBuilder;
use App\Csv\CsvInterface;
use League\Csv\Writer;
use Monolog\Test\TestCase;

class CsvBuilderTest extends TestCase
{
    public function testBuild(): void
    {
        $csv = $this->createMock(CsvInterface::class);
        $csv->method('getDelimiter')->willReturn(';');
        $headers = [
            'HEADER 1',
            'HEADER 2',
            'HEADER 3',
        ];
        $dataSources = [
            ['HEADER 1' => 'COLUMN 11', 'HEADER 2' => 'COLUMN 12', 'HEADER 3' => 'COLUMN 13'],
            ['HEADER 1' => 'COLUMN 21', 'HEADER 2' => 'COLUMN 22', 'HEADER 3' => 'COLUMN 23'],
            ['HEADER 1' => 'COLUMN 31', 'HEADER 2' => 'COLUMN 32', 'HEADER 3' => 'COLUMN 33'],
            ['HEADER 1' => 'COLUMN 41', 'HEADER 2' => 'COLUMN 42', 'HEADER 3' => 'COLUMN 43'],
        ];
        $csv->method('getHeaders')->willReturn($headers);
        $csv->method('getDataSources')->willReturn($dataSources);
        $csv->method('transformDataSourceItemToRow')->willReturnOnConsecutiveCalls(
            ['HEADER 1' => 'COLUMN 11', 'HEADER 2' => 'COLUMN 12', 'HEADER 3' => 'COLUMN 12-COLUMN 13'],
            ['HEADER 1' => 'COLUMN 21', 'HEADER 2' => 'COLUMN 22', 'HEADER 3' => 'COLUMN 22-COLUMN 23'],
            ['HEADER 1' => 'COLUMN 31', 'HEADER 2' => 'COLUMN 32', 'HEADER 3' => 'COLUMN 32-COLUMN 33'],
            ['HEADER 1' => 'COLUMN 41', 'HEADER 2' => 'COLUMN 42', 'HEADER 3' => 'COLUMN 42-COLUMN 43'],
        );
        $expectedCsvWriter = Writer::createFromFileObject(new \SplTempFileObject());
        $expectedCsvWriter->setDelimiter($csv->getDelimiter());
        $expectedCsvWriter->insertOne($headers);

        foreach ($dataSources as $item) {
            $data = [
                $item['HEADER 1'],
                $item['HEADER 2'],
                \sprintf('%s-%s', $item['HEADER 2'], $item['HEADER 3']),
            ];
            $expectedCsvWriter->insertOne($data);
        }

        $expectedCsv = \sprintf("\xEF\xBB\xBF%s", $expectedCsvWriter->toString());
        $cvsBuilder = new CsvBuilder();

        $this->assertSame($expectedCsv, $cvsBuilder->build($csv, []));
    }
}
