<?php

namespace App\Service\Ypareo\Model;

class CollectionStandardContractModel extends AbstractCollectionModel
{
    public function addElement(StandardContractModel $element): static
    {
        $key = $element->getYpareoUid();

        if (isset($this->elements[$key])) {
            return $this;
        }

        $this->elements[$key] = $element;

        return $this;
    }

    /**
     * @return StandardContractModel[]
     */
    public function getElements(): array
    {
        return $this->elements;
    }
}
