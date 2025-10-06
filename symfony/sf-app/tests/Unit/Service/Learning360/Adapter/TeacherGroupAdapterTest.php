<?php

namespace App\tests\Unit\Service\Learning360\Adapter;

use App\Entity\Teacher;
use App\Service\Learning360\Adapter\TeacherGroupAdapter;
use PHPUnit\Framework\TestCase;

/**
 * @group l360
 */
class TeacherGroupAdapterTest extends TestCase
{
    public function testTeacherGroupAdapter(): void
    {
        $teacher = $this->createMock(Teacher::class);
        $teacher->method('getName')->willReturn('Jean Prof');

        $adapter = new TeacherGroupAdapter($teacher);

        $this->assertSame('Jean Prof', $adapter->getGroupName());
        $this->assertSame('THREE_SIXTY_LEARNING_ROOT_TEACHER', $adapter->getGroupParentId());
    }
}
