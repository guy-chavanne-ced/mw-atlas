<?php

namespace App\Service\Ypareo\TypeConverter;

use App\Entity\Igor\LogIgorImport;
use App\Service\Igor\Converter\ActionProductionConverter;
use App\Service\Igor\TypeConverter\TypeConverter;
use App\Service\Ypareo\Converter\ContractConverter;
use App\Service\Ypareo\Converter\CourseTypeConverter;

class ContractLineTypeConverter extends TypeConverter
{
    public function __construct(
        private readonly ContractConverter $contractConverter,
        private readonly ActionProductionConverter $actionProductionConverter,
        private readonly CourseTypeConverter $courseTypeConverter,
    ) {
    }

    /**
     * @param array $data
     * @return LogIgorImport[]
     */
    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        try {
            $data['contract'] = $this->contractConverter->convert($data['contract']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'contract', $savData);
        }

        try {
            $data['actionProduction'] = $this->actionProductionConverter->convert($data['actionProduction']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'actionProduction', $savData);
        }

        try {
            $data['courseType'] = $this->courseTypeConverter->convert($data['courseType']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'courseType', $savData);
        }

        try {
            $data['cost'] = (float) $data['cost'];
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'cost', $savData);
        }

        try {
            $data['ypareoUid'] = (int) $data['ypareoUid'];
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'ypareoUid', $savData);
        }

        return $logs;
    }
}
