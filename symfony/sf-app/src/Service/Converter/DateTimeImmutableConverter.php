<?php

namespace App\Service\Converter;

class DateTimeImmutableConverter implements ConverterInterface
{
    /**
     * @param string $value
     * @param array $options
     * @return \DateTimeImmutable
     * @throws ConverterException
     */
    public function convert(mixed $value, array $options): mixed
    {
        if ($value === '') {
            return null;
        } else {
            $dateTime = \DateTimeImmutable::createFromFormat($options['format'], $value);
        }

        if ($dateTime === false) {
            throw new ConverterException('CANNOT CONVERT DATETIME');
        }

        return $dateTime;
    }
}
