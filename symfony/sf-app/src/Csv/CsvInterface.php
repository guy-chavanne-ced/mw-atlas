<?php

namespace App\Csv;

interface CsvInterface
{
    public function getDelimiter(): string;

    /**
     * @return string[]
     */
    public function getHeaders(): array;

    /**
     * @return mixed[]
     */
    public function getDataSources(array $parameters): iterable;

    /**
     * @return string[]
     */
    public function transformDataSourceItemToRow(mixed $item): array;

    public function getFilename(): string;
}
