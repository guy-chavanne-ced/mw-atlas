<?php

namespace App\Service\Learning360\Group;

use App\Entity\Student;
use App\Entity\Teacher;
use App\Entity\Learning360GroupTeacher;
use App\Entity\Learning360Promotion;
use App\Entity\Learning360Td;
use App\Interface\Learning360\SynchronizableUserInterface;
use Doctrine\ORM\EntityManagerInterface;

readonly class GroupSynchronizer
{
    public function __construct(
        private GroupService $groupService,
        private EntityManagerInterface $em
    ) {
    }

    public function synchronize(SynchronizableUserInterface $person): void
    {
        $userId = $person->getLearning360Id();
        $targetGroups = $person->getTargetGroupIds();

        try {
            $currentGroups = $this->groupService->getUserGroupIds(userId: $userId);
        } catch (\RuntimeException $e) {
            return;
        }

        $toAssign = \array_values(\array_diff($targetGroups, $currentGroups));
        $toUnassign = \array_values(\array_diff($currentGroups, $targetGroups));

        if (count($targetGroups) <= 0) {
            unset($toUnassign[$_ENV['THREE_SIXTY_LEARNING_STAND_BY_GROUP']]);
        }

        if (get_class($person) == Teacher::class) {
            unset($toUnassign[$person->getLearning360GroupTeacher()->getLearning360Uid()]);
            ;
        }

        foreach ($toAssign as $groupId) {
            try {
                $this->groupService->addUserToGroup(
                    userId: $userId,
                    groupId: $groupId,
                    role: $this->getRole($person, $groupId)
                );
            } catch (\RuntimeException $e) {
                continue;
            }
        }

        foreach ($toUnassign as $groupId) {
            try {
                $this->groupService->removeUserFromGroup(userId: $userId, groupId: $groupId);
            } catch (\RuntimeException $e) {
                continue;
            }
        }
    }

    public function getRole(object $person, string $idGroup360): string
    {
        $getClass = get_class($person);
        if ($getClass == Student::Class) {
            return 'learner';
        }

        $learning360Promotion = $this
            ->em
            ->getRepository(Learning360Promotion::class)
            ->findOneBy(['learning360Uid' => $idGroup360]);
        $learning360Td = $this
            ->em
            ->getRepository(Learning360Td::class)
            ->findOneBy(['learning360Uid' => $idGroup360]);
        $learning360GroupTeacher = $this
            ->em
            ->getRepository(Learning360GroupTeacher::class)
            ->findOneBy(['learning360Uid' => $idGroup360]);
        if (
            $learning360Promotion != null or
            $learning360Td != null
        ) {
            return 'coach';
        } elseif ($learning360GroupTeacher != null) {
            return 'author';
        }

        return 'learner';
    }
}
