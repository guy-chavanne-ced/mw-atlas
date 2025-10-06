<?php

namespace App\tests\Unit\Service\Hyperplanning\Mapper;

use App\Entity\Igor\Course;
use App\Entity\Week;
use App\Entity\Year;
use App\Service\Hyperplanning\Mapper\CourseMapper;
use App\Service\Hyperplanning\Model\CourseForTeamsLinkModel;
use Monolog\Test\TestCase;

class CourseMapperTest extends TestCase
{
    public function testConvert(): void
    {
        $course = (new Course())
            ->setHpUid('hpUid')
            ->setWeek(
                (new Week())
                    ->setHpNumber(1)
                    ->setYear((new Year())->setName('yearName'))
            )
            ->setTeamsLink('teamsLink');

        $this->assertEquals(
            new CourseForTeamsLinkModel('hpUid', 1, 'teamsLink', 'yearName'),
            (new CourseMapper())->convert($course)
        );
    }
}
