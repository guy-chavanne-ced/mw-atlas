<?php

namespace App\Csv\Builder;

use App\Csv\CsvInterface;
use League\Csv\Writer;

class CsvBuilder
{
    public function build(CsvInterface $csv, array $parameters): string
    {
        $csvWriter = Writer::createFromFileObject(new \SplTempFileObject());
        $csvWriter->setDelimiter($csv->getDelimiter());
        $csvWriter->insertOne($csv->getHeaders());

        foreach ($csv->getDataSources($parameters) as $item) {
            $csvWriter->insertOne($csv->transformDataSourceItemToRow($item));
        }

        return \sprintf("\xEF\xBB\xBF%s", $csvWriter->toString());
    }
}
