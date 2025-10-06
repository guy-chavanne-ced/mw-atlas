<?php

namespace App\Service\Ypareo\TypeConverter;

use App\Entity\Igor\LogIgorImport;
use App\Service\Converter\DateTimeImmutableConverter;
use App\Service\Igor\TypeConverter\TypeConverter;
use App\Service\Ypareo\Converter\ActionProductionConverter;
use App\Service\Ypareo\Converter\ContractConverter;

class ComplementaryActivityTypeConverter extends TypeConverter
{
    public function __construct(
        private readonly DateTimeImmutableConverter $dateTimeConverter,
        private readonly ContractConverter $contractConverter,
        private readonly ActionProductionConverter $actionProductionConverter,
    ) {
    }

    /**
     * @param array $data
     * @return LogIgorImport[]
     */
    public function convert(&$data): array
    {
        $dataBeforeUpdate = $data;
        $logs = [];

        try {
            $data['actionProduction'] = $this->actionProductionConverter->convert($data['actionProduction']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'actionProduction', $dataBeforeUpdate);
        }

        try {
            $data['contract'] = $this->contractConverter->convert($data['contract']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'contract', $dataBeforeUpdate);
        }

        try {
            $data['cost'] = (float) $data['cost'];
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'cost', $dataBeforeUpdate);
        }

        try {
            $data['quantity'] = (float) $data['quantity'];
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'quantity', $dataBeforeUpdate);
        }

        try {
            $data['applicationDate'] = $this->dateTimeConverter->convert(
                $data['applicationDate'],
                ['format' => 'Y-m-d H:i:s']
            );
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'startAt', $dataBeforeUpdate);
        }

        try {
            $data['ypareoUid'] = (int) $data['ypareoUid'];
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'ypareoUid', $dataBeforeUpdate);
        }

        return $logs;
    }
}
