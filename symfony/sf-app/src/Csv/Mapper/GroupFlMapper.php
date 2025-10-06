<?php

namespace App\Csv\Mapper;

use App\Csv\Model\GroupFlModel;
use App\Entity\Year;
use App\Enum\GroupFlPeriodCodeEnum;

class GroupFlMapper
{
    public function convert(array $data, Year $previousYear, Year $currentYear): GroupFlModel
    {
        $startAt = new \DateTimeImmutable($data['START_AT']);
        $stopAt = new \DateTimeImmutable($data['STOP_AT']);

        return new GroupFlModel(
            (int) $data['GROUP_ID'],
            (string) $data['GROUP_SHORT_NAME'],
            (string) $data['GROUP_MIDDLE_NAME'],
            (string) $data['GROUP_LONG_NAME'],
            $this->getStartAt($startAt, $previousYear),
            $this->getStopAt($stopAt, $currentYear),
            (int) $data['MAX_WORKFORCE'],
            (string) $data['CODE_SITE'],
            (string) $data['TRAINING_CODE'],
            $this->getGroupFlPeriod($startAt, $previousYear)
        );
    }

    private function getStartAt(\DateTimeImmutable $startAt, Year $year): \DateTimeImmutable
    {
        if ($startAt < $year->getStartAt()) {
            return $year->getStartAt();
        }

        return $startAt;
    }

    private function getStopAt(\DateTimeImmutable $stopAt, Year $year): \DateTimeImmutable
    {
        if ($stopAt > $year->getStopAt()) {
            return $year->getStopAt();
        }

        return $stopAt;
    }

    private function getGroupFlPeriod(\DateTimeImmutable $startAt, Year $previousYear,): GroupFlPeriodCodeEnum
    {
        if ($startAt < $previousYear->getStopAt()) {
            return GroupFlPeriodCodeEnum::PREVIOUS_PERIOD;
        }

        return GroupFlPeriodCodeEnum::CURRENT_PERIOD;
    }
}
