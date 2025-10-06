<?php

namespace App\Service\Hyperplanning\TypeConverter;

use App\Entity\Igor\LogIgorImport;
use App\Service\Converter\ClassGroup\ClassGroupByIdConverter;
use App\Service\Converter\Teacher\TeacherByIdConverter;
use App\Service\Converter\YearConverter;
use App\Service\Igor\TypeConverter\TypeConverter;

class TeacherClassGroupTypeConverter extends TypeConverter
{
    public function __construct(
        private readonly TeacherByIdConverter $teacherByIdConverter,
        private readonly ClassGroupByIdConverter $classGroupByIdConverter,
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
            $data['teacher'] = $this->teacherByIdConverter->convert($data['teacher']);
        } catch (\Exception $e) {
            $logs[] = $this->log($e->getMessage(), 'teacher', $savData);
        }

        try {
            $data['classGroup'] = $this->classGroupByIdConverter->convert($data['classGroup']);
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
