<?php

namespace App\Service\Hyperplanning\Model;

class CollectionTeacherClassGroupModel extends AbstractCollectionModel
{
    public function addElement(TeacherClassGroupModel $element): static
    {
        $key = \sprintf('%d-%d-%d', $element->getTeacher(), $element->getClassGroup(), $element->getYear());

        if (isset($this->elements[$key])) {
            return $this;
        }

        $this->elements[$key] = $element;

        return $this;
    }

    /**
     * @return TeacherClassGroupModel[]
     */
    public function getElements(): array
    {
        return $this->elements;
    }
}
