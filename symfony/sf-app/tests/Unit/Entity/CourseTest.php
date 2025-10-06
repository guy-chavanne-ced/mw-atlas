<?php

namespace App\tests\Unit\Entity;

use App\Entity\Igor\Course;
use PHPUnit\Framework\TestCase;

class CourseTest extends TestCase
{
    public function testCanGetAndSetData(): void
    {
        $course = new Course();

        $course->setShortUniqKey('CP0001021-DD20230112080000-DF230112100000')
            ->setLongUniqKey(
                'AP0161309-CG0226522141/13-M010434-E0401075-CP0001021-CF0001021-DD20230112080000-DF230112100000-S(00)'
            )
            ->setHpUid('1501');

        self::assertSame('CP0001021-DD20230112080000-DF230112100000', $course->getShortUniqKey());
        self::assertSame(
            'AP0161309-CG0226522141/13-M010434-E0401075-CP0001021-CF0001021-DD20230112080000-DF230112100000-S(00)',
            $course->getLongUniqKey()
        );
        self::assertSame('1501', $course->getHpUid());
    }

    public function sizeDescriptionProvider(): \Generator
    {
        yield '120 mn Long Course' => [120, 'Long'];
        yield '60 mn Normal Course' => [60, 'Normal'];
        yield '15 mn Short Course' => [15, 'Short'];
    }
}
