<?php

namespace App\Service\Ypareo\Model;

class CollectionCourseTypeModel extends AbstractCollectionModel
{
    public function addElement(CourseTypeModel $element): static
    {
        $key = $element->getYpareoUid();

        if (isset($this->elements[$key])) {
            return $this;
        }

        $this->elements[$key] = $element;

        return $this;
    }

    /**
     * @return CourseTypeModel[]
     */
    public function getElements(): array
    {
        return $this->elements;
    }
}
