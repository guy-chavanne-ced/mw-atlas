<?php

namespace App\Service\Hyperplanning;

use App\Entity\Week;

class HpDateService extends HpSoapService
{
    public \DateTimeImmutable $firstDay;
    public int $weekGap;

    public function init($year, $hpParameters = null)
    {
        $this->firstDay = $this->entityManager->getRepository(Week::class)->getFirstWeek($year)?->getStartAt();
        $this->weekGap = (int)$this->firstDay->format('W') - 1;
    }

    public function getHpDuration(\DateTimeImmutable $start, \DateTimeImmutable $stop): float
    {
        $interval = $stop->diff($start);
        $minutes = $interval->h * 60 + $interval->i;

        return $minutes / 60 / 24;
    }

    public function minutesToHpDuration($minutes): float
    {
        return $minutes / 60 / 24;
    }

    public function getHpWeekNum(\DateTimeImmutable $date): int
    {
        return ($date->format('W') - $this->weekGap + 52) % 52;
    }

    public function getHpDateDelay(\DateTimeImmutable $date): float
    {
        $dayShift = $date->format('N') - 1;
        $previousMonday = $date->sub(new \DateInterval('P' . $dayShift . 'D'));
        $previousMonday = $previousMonday->setTime(0, 0, 0);

        $interval = $previousMonday->diff($date);
        $mnsNum = $interval->d * 24 * 60 + $interval->h * 60 + $interval->i;
        $delay = $this->minutesToHpDuration($mnsNum);

        return $delay;
    }
}
