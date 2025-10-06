<?php

namespace App\Enum;

class EnumHelper
{
    /**
     * @param class-string<T> $enumClass
     */
    public static function values(string $enumClass): array
    {
        if (!enum_exists($enumClass)) {
            throw new \InvalidArgumentException("The provided class is not a valid enum.");
        }

        return \array_map(
            fn($case) => $case instanceof \BackedEnum ? $case->value : $case->name,
            $enumClass::cases()
        );
    }
}
