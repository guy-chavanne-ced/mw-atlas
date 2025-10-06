<?php

namespace App\Service\Igor\TypeConverter;

use App\Entity\Igor\LogIgorImport;

abstract class TypeConverter
{
    abstract public function convert(&$data): array;

    protected function getFindError($classname, $attribName, $attribValue): string
    {
        return "can't find $classname with < $attribName=$attribValue > value";
    }

    protected function getAttribError($attribName, $attribValue): string
    {
        return "can't convert $attribName with < $attribValue > value";
    }

    protected function log($message, $attribName, $data, $value = null): LogIgorImport
    {
        $log = new LogIgorImport();
        $log
            ->setMessage($message)
            ->setAttribName($attribName)
            ->setValue($value ?: $data[$attribName]);

        return $log;
    }
}
