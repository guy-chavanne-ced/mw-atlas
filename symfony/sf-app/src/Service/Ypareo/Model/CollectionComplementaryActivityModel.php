<?php

namespace App\Service\Ypareo\Model;

class CollectionComplementaryActivityModel extends AbstractCollectionModel
{
    public function addElement(ComplementaryActivityModel $element): static
    {
        $key = $element->getYpareoUid();

        if (isset($this->elements[$key])) {
            return $this;
        }

        $this->elements[$key] = $element;

        return $this;
    }

    /**
     * @return ComplementaryActivityModel[]
     */
    public function getElements(): array
    {
        return $this->elements;
    }
}
