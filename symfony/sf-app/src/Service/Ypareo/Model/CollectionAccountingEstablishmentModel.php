<?php

namespace App\Service\Ypareo\Model;

class CollectionAccountingEstablishmentModel extends AbstractCollectionModel
{
    public function addElement(AccountingEstablishmentModel $element): static
    {
        $key = $element->getIgorUid();

        if (isset($this->elements[$key])) {
            return $this;
        }

        $this->elements[$key] = $element;

        return $this;
    }

    /**
     * @return AccountingEstablishmentModel[]
     */
    public function getElements(): array
    {
        return $this->elements;
    }
}
