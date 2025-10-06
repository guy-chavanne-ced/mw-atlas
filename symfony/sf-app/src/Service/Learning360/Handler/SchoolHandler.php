<?php

namespace App\Service\Learning360\Handler;

use App\Entity\School;
use App\Factory\Learning360\GroupFactory;
use App\Interface\Learning360\HandlerInterface;
use App\Service\Learning360\Adapter\SchoolAdapter;
use App\Service\Learning360\Adapter\SchoolTeacherAdapter;
use App\Service\Learning360\CsvLogger;
use App\Service\Learning360\Group\GroupMappingPersister;

readonly class SchoolHandler implements HandlerInterface
{
    public function __construct(
        private GroupFactory $factory,
        private GroupMappingPersister $persister,
        private CsvLogger $simulationLogger,
        private bool $simulationMode,
    ) {
    }

    public function supports(object $object): bool
    {
        return $object instanceof School;
    }

    /**
     * @param object $object
     * @return bool
     */
    public function create(object $object): bool
    {
        /** @var School $object */
        $adapter = new SchoolAdapter($object);
        $groupId = $this->factory->create(object: $adapter);

        if ($this->simulationMode === true) {
            $adapter = new SchoolTeacherAdapter(school: $object);
            $payload = [
                'name' => $adapter->getGroupName(),
                'public' => 'false',
                'parent' => $adapter->getGroupParentId(),
                'custom' => $adapter->getCustomIdentifier(),
            ];


            $this->simulationLogger->addSubObjectInfo(
                parentUid: $object->getIgorUid(),
                objectType: 'SchoolTeacher',
                name: sprintf(
                    '%s (%s)',
                    $object->getBrand()->getIgorShortName(),
                    $object->getRegion()->getIgorName()
                ),
                status: 'creation needed',
                endpoint: '/groups',
                method: 'POST',
                payload: $payload
            );
        }

        if (null != $groupId) {
            $this->persister->persist(entity: $adapter->getEntity(), groupId: $groupId);
            $adapterSchoolTeacher = new SchoolTeacherAdapter(school: $adapter->getEntity());
            $groupId360SchoolTeacher = $this->factory->create(object: $adapterSchoolTeacher);
            $this->persister->persist(entity: $adapterSchoolTeacher->getEntity(), groupId: $groupId360SchoolTeacher);
        }
        return true;
    }

    /**
     * @param object $object
     * @return bool
     */
    public function update(object $object): bool
    {
        /** @var School $object */
        $adapter = new SchoolAdapter($object);
        $this->factory->update(object: $adapter);

        $adapterSchoolTeacher = new SchoolTeacherAdapter(school: $object);
        $this->factory->update(object: $adapterSchoolTeacher);
        $this->persister->setToSynchronize(entity: $object);

        return true;
    }
}
