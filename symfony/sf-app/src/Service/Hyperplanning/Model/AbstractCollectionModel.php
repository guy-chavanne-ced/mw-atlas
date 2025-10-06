<?php

namespace App\Service\Hyperplanning\Model;

use Symfony\Component\PropertyAccess\PropertyAccess;

abstract class AbstractCollectionModel
{
    public function __construct(
        protected array $elements = [],
    ) {
    }

    public function toArray(array $fields): array
    {
        $data = [];
        $propertyAccess = PropertyAccess::createPropertyAccessor();

        foreach ($this->elements as $element) {
            $dataValues = [];

            foreach ($fields as $field) {
                $dataValues[$field] = $propertyAccess->getValue($element, $field);
            }

            $data[] = $dataValues;
        }

        return $data;
    }
}
