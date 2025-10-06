<?php

namespace App\Service\Ypareo\TypeConverter;

use App\Entity\Igor\LogIgorImport;
use App\Service\Converter\ContractStatusConverter;
use App\Service\Converter\DateTimeImmutableConverter;
use App\Service\Converter\StandardContractConverter;
use App\Service\Igor\TypeConverter\TypeConverter;
use App\Service\Ypareo\Converter\AccountingEstablishmentConverter;
use App\Service\Ypareo\Converter\TeacherConverter;

class ContractTypeConverter extends TypeConverter
{
    public function __construct(
        private readonly DateTimeImmutableConverter $dateTimeConverter,
        private readonly TeacherConverter $teacherConverter,
        private readonly AccountingEstablishmentConverter $accountingEstablishmentConverter,
        private readonly ContractStatusConverter $contractStatusConverter,
        private readonly StandardContractConverter $standardContractConverter,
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
            $data['startAt'] = $this->dateTimeConverter->convert($data['startAt'], ['format' => 'Y-m-d H:i:s']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'startAt', $savData);
        }

        try {
            $data['stopAt'] = $this->dateTimeConverter->convert($data['stopAt'], ['format' => 'Y-m-d H:i:s']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'stopAt', $savData);
        }

        try {
            $data['teacher'] = $this->teacherConverter->convert($data['teacher']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'teacher', $savData);
        }

        try {
            $data['accountingEstablishment'] = $this->accountingEstablishmentConverter->convert(
                $data['accountingEstablishment']
            );
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'accountingEstablishment', $savData);
        }

        try {
            $data['contractStatus'] = $this->contractStatusConverter->convert($data['contractStatus']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'contractStatus', $savData);
        }

        try {
            $data['standardContract'] = $this->standardContractConverter->convert($data['standardContract']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'standardContract', $savData);
        }

        return $logs;
    }
}
