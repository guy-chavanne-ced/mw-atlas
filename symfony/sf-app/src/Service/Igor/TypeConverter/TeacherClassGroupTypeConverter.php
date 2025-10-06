<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Igor\LogIgorImport;
use App\Service\Converter\ClassGroup\ClassGroupByIgorUidConverter;
use App\Service\Converter\Teacher\TeacherByIgorUidConverter;
use App\Service\Converter\YearConverter;

class TeacherClassGroupTypeConverter extends TypeConverter
{
    public function __construct(
        private readonly TeacherByIgorUidConverter $teacherByIgorUidConverter,
        private readonly ClassGroupByIgorUidConverter $classGroupByIgorUidConverter,
        private readonly YearConverter $yearConverter,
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
            $data['teacher'] = $this->teacherByIgorUidConverter->convert($data['teacher']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'teacher', $savData);
        }

        try {
            $data['classGroup'] = $this->classGroupByIgorUidConverter->convert($data['classGroup']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'classGroup', $savData);
        }

        try {
            $data['year'] = $this->yearConverter->convert($data['year']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'year', $savData);
        }

        return $logs;
    }
}
