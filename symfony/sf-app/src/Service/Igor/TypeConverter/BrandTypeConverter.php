<?php

namespace App\Service\Igor\TypeConverter;

class BrandTypeConverter extends TypeConverter
{
    public function convert(&$data): array
    {
        $savData = $data;
        $logs = [];

        //convert igorCreatedAt
        try {
            if ($data['igorCreatedAt']) {
                ($data['igorCreatedAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u', //sql
                    //                    'Y-m-d H:i:s.uu', //csv
                    $data['igorCreatedAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception $e) {
            $logs[] = $this->log('CANNOT FORMAT', 'igorCreatedAt', $savData);
        }

        //convert igorUpdatedAt
        try {
            if ($data['igorUpdatedAt']) {
                ($data['igorUpdatedAt'] = \DateTimeImmutable::createFromFormat(
                    'Y-m-d H:i:s.u', //sql
                    //                    'Y-m-d H:i:s.uu', //csv
                    $data['igorUpdatedAt']
                ))
                || throw new \Exception();
            }
        } catch (\Exception $e) {
            $logs[] = $this->log('CANNOT FORMAT', 'igorUpdatedAt', $savData);
        }

        return $logs;
    }
}
