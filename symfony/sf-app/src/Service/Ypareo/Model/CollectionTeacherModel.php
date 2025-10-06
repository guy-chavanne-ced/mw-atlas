<?php

namespace App\Service\Ypareo\Model;

class CollectionTeacherModel extends AbstractCollectionModel
{
    public function addElement(TeacherModel $element): static
    {
        $key = $element->getIgorUid();

        if (isset($this->elements[$key])) {
            return $this;
        }

        $this->elements[$key] = $element;

        return $this;
    }

    /**
     * @return TeacherModel[]
     */
    public function getElements(): array
    {
        return $this->elements;
    }
}
