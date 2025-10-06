<?php

namespace App\Service\Learning360\Handler;

use App\Entity\Student;
use App\Entity\Teacher;
use App\Factory\Learning360\GroupFactory;
use App\Factory\Learning360\UserAdapterFactory;
use App\Interface\Learning360\HandlerInterface;
use App\Interface\Learning360\UserAdapterInterface;
use App\Service\Learning360\Adapter\SynchronizableUserAdapter;
use App\Service\Learning360\Adapter\TeacherGroupAdapter;
use App\Service\Learning360\ApiLogger;
use App\Service\Learning360\CsvLogger;
use App\Service\Learning360\Group\GroupMappingPersister;
use App\Service\Learning360\Group\GroupService;
use App\Service\Learning360\Group\GroupSynchronizer;
use App\Service\Learning360\UserService;
use App\Service\Learning360\UtilityLink\LinkSynchronizer;
use Throwable;

readonly class GenericUserHandler implements HandlerInterface
{
    public function __construct(
        private UserService $userService,
        private GroupSynchronizer $groupSynchronizer,
        private GroupMappingPersister $groupPersister,
        private GroupFactory $groupFactory,
        private GroupService $groupService,
        private UserAdapterFactory $userFactory,
        private LinkSynchronizer $linkSynchronizer,
        private ApiLogger $logger,
        private CsvLogger $simulationLogger,
        private bool $simulationMode,
    ) {
    }

    public function supports(object $object): bool
    {
        return $object instanceof Student || $object instanceof Teacher;
    }

    public function create(object $object): bool
    {
        /** @var UserAdapterInterface $object */
        $adapter = $this->userFactory->createAdapter(entity: $object);
        $userId = $this->userService->create(adapter: $adapter);

        if ($this->simulationMode === true && $object instanceof Teacher) {
            $adapter = new TeacherGroupAdapter(teacher: $object);
            $payload = [
                'name' => $adapter->getGroupName(),
                'public' => 'false',
                'parent' => $adapter->getGroupParentId(),
                'custom' => $adapter->getCustomIdentifier(),
            ];

            $this->simulationLogger->addSubObjectInfo(
                parentUid: $object->getIgorUid(),
                objectType: 'TeacherGroup',
                name: sprintf("Group for %s %s", $object->getFirstName(), $object->getName()),
                status: 'creation needed',
                endpoint: '/groups',
                method: 'POST',
                payload: $payload
            );
        }

        if (null == $userId) {
            return false;
        }

        if (null !== $adapter->getCustomFields()) {
            try {
                $this->userService->updateCustomFields(adapter: $adapter, userId: $userId);
            } catch (Throwable $exception) {
                $this->logger?->log(sprintf("[GenericUserHandler::create] CustomFields: %s", $exception->getMessage()));
                return false;
            }
        }

        try {
            $this->linkSynchronizer->synchronize($object);
        } catch (Throwable $exception) {
            $this->logger?->log(sprintf("[GenericUserHandler::create] Links: %s", $exception->getMessage()));
            return false;
        }

        $this->userService->persistEntity(adapter: $adapter, userId: $userId);

        if ($object instanceof Teacher) {
            $adapter = new TeacherGroupAdapter(teacher: $object);
            $groupId = $this->groupFactory->create(object: $adapter);
            $this->groupPersister->persist(entity: $object, groupId: $groupId);
            $this->groupService->addUserToGroup(userId: $userId, groupId: $groupId, role: 'author');
        }

        return true;
    }

    public function update(object $object): bool
    {
        /** @var UserAdapterInterface $object */
        $adapter = $this->userFactory->createAdapter(entity: $object);
        $userId360 = $adapter->getLearning360Id();

        if (null == $userId360) {
            return false;
        }

        if (null !== $adapter->getCustomFields()) {
            try {
                $this->userService->updateCustomFields(adapter: $adapter, userId: $userId360);
            } catch (Throwable $exception) {
                $this->logger?->log(sprintf("[GenericUserHandler::update] CustomFields: %s", $exception->getMessage()));
                return false;
            }
        }

        try {
            $this->linkSynchronizer->synchronize($object);
        } catch (Throwable $exception) {
            $this->logger?->log(sprintf("[GenericUserHandler::update] Links: %s", $exception->getMessage()));
            return false;
        }

        $this->groupPersister->setToSynchronize(entity: $adapter->getEntity());

        if ($object instanceof Teacher) {
            $adapterGroupTeacher = new TeacherGroupAdapter(teacher: $object);
            $this->groupFactory->update(object: $adapterGroupTeacher);
            $this->groupPersister->setToSynchronize(entity: $adapterGroupTeacher->getEntity());
        }

        $adapterGroup = new SynchronizableUserAdapter(
            id360: $userId360,
            role: $adapter->getLearning360Role(),
            targetGroupIds: $adapter->getTargetGroupIds(),
        );

        $this->groupSynchronizer->synchronize($adapterGroup);
        $this->userService->persistSyncRights(adapter: $adapter);

        return true;
    }
}
