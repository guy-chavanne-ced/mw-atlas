<?php

namespace App\Service\Converter;

interface ConverterInterface
{
    public function convert(mixed $value, array $options): mixed;
}
