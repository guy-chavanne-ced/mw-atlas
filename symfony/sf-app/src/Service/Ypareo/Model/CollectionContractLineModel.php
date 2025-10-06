<?php

namespace App\Service\Ypareo\Model;

class CollectionContractLineModel extends AbstractCollectionModel
{
    public function addElement(ContractLineModel $element): static
    {
        $key = $element->getYpareoUid();

        if (isset($this->elements[$key])) {
            return $this;
        }

        $this->elements[$key] = $element;

        return $this;
    }

    /**
     * @return ContractLineModel[]
     */
    public function getElements(): array
    {
        return $this->elements;
    }
}
