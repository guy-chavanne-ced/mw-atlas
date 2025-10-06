<?php

namespace App\Service\Igor\TypeConverter;

class TeacherTypeConverter extends TypeConverter
{
    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //convert firstName
        $data['firstName'] === null
        && $data['firstName'] = '';

        //convert birthDate
        try {
            if ($data['birthDate'] && 'NULL' !== $data['birthDate']) {
                ($data['birthDate'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u', //sql
                    //                    'Y-m-d H:i:s', //csv
                    $data['birthDate']
                ))
                || throw new \Exception();
            } else {
                $data['birthDate'] = null;
            }
        } catch (\Exception) {
            $logs[] = $this->log('CANNOT FORMAT', 'birthDate', $savData);
        }

        return $logs;
    }
}
