<?php

namespace App\Service\Igor;

use Symfony\Component\PropertyAccess\PropertyAccess;

class HydratorService
{
    private string $uniqKey;
    private string $className;

    public function init($uniqKey, $className): void
    {
        $this->uniqKey = $uniqKey;
        $this->className = $className;
    }

    public function setFromArray(&$object, $data): void
    {
        $propertyAccessor = PropertyAccess::createPropertyAccessor();
        foreach ($data as $key => $value) {
            $propertyAccessor->setValue($object, $key, $value);
        }
    }

    public function isUpToDate($object, $data): bool
    {
        $propertyAccessor = PropertyAccess::createPropertyAccessor();
        foreach ($data as $key => $value) {
            if (gettype($value) === 'object' and get_class($value) === 'DateTimeImmutable') {
                if ($propertyAccessor->getValue($object, $key)?->getTimestamp() !== $value->getTimestamp()) {
                    return false;
                }
            } else {
                if ($propertyAccessor->getValue($object, $key) !== $value) {
                    return false;
                }
            }
        }
        return true;
    }
}
