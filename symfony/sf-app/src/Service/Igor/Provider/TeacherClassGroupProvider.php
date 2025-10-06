<?php

namespace App\Service\Igor\Provider;

use App\Entity\Igor\Region;
use App\Entity\Year;
use App\Service\Igor\SqlIgorService;

class TeacherClassGroupProvider
{
    public function __construct(
        private readonly SqlIgorService $sqlIgorService
    ) {
    }

    public function getListTeacherClassGroup(Year $year, Region $region): array
    {
        $datas = $this->sqlIgorService->getListTeacherClassGroup($year, $region);

        foreach ($datas as &$data) {
            $data['year'] = $year->getId();
        }
        unset($data);

        return $datas;
    }
}
