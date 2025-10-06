<?php

namespace App\Service;

class CsvService
{
    private string $path;
    private array $mapping;
    private $filePointer;
    private array $header = [];
    public array $datas = [];

    public function __construct(
        private readonly array $fullPaths,
        private readonly array $mappings,
    ) {
    }

    public function getData(string $cmdName, ?string $uniqKey = null): array
    {
        $this->path = $this->fullPaths[$cmdName];
        $this->mapping = $this->mappings[$cmdName];

        $this->openFile();
        $this->readHeader();
        $this->readRows($uniqKey);

        return $this->datas;
    }

    public function getDuplicates($datas, $key): array
    {
        $counts = array_count_values(array_column($datas, $key));
        $duplicates = array_filter($counts, function ($count) {
            return $count > 1;
        });
        return array_keys($duplicates);
    }

    private function openFile(): void
    {
        try {
            $this->filePointer = fopen($this->path, 'r');
        } catch (\Exception $e) {
            $this->filePointer = null;
        }
    }

    private function readHeader(): void
    {
        foreach (fgetcsv($this->filePointer, 1000, "|") as $k => $columnName) {
            if (isset($this->mapping[$columnName])) {
                $this->header[$k] = $this->mapping[$columnName];
            }
        }
    }

    private function readRows(?string $uniqKey = null): void
    {
        $keys = [];

        $colsNum = array_keys($this->header);
        while (($row = fgetcsv($this->filePointer, 1000, "|")) !== false) {
            $data = [];
            // todo: Ignorer les lignes vides

            foreach ($row as $colNum => $value) {
                if (in_array($colNum, $colsNum)) {
                    $data[$this->header[$colNum]] = (string)mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
                    //$data[$this->header[$colNum]] = (string)$value;
                }
            }

            //skip duplicates if necessary
            if ($uniqKey !== null) {
                if (in_array($data[$uniqKey], $keys)) {
                    continue;
                } else {
                    $keys[] = $data[$uniqKey];
                }
            }

            $this->datas[] = $data;
        }
    }
}
