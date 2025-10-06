<?php

namespace App\Service\Ypareo\Model;

class CollectionContractModel extends AbstractCollectionModel
{
    public function addElement(ContractModel $element): static
    {
        $key = $element->getYpareoUid();

        if (isset($this->elements[$key])) {
            return $this;
        }

        $this->elements[$key] = $element;

        return $this;
    }

    /**
     * @return ContractModel[]
     */
    public function getElements(): array
    {
        return $this->elements;
    }
}
