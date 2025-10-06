<?php

namespace App\Doctrine\DBAL\Query;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Query\QueryBuilder;
use Doctrine\DBAL\Types\Type;
use Doctrine\DBAL\Types\Types;

class InterpolateQueryBuilder extends QueryBuilder
{
    public function getInterpolatedSql(): string
    {
        $sql = $this->getSQL();
        $params = $this->getParameters();
        $types = $this->getParameterTypes();
        $platform = $this->getConnection()->getDatabasePlatform();
        $positionalParameters = false;

        if (\array_keys($params) === \range(0, \count($params) - 1)) {
            $positionalParameters = true;
        }

        if (!$positionalParameters) {
            foreach ($params as $key => $value) {
                $type = $types[$key] ?? $this->detectType($value);
                $formattedValue = $this->formatValue($value, $type, $platform);

                if (\is_string($key) && false !== \strpos($sql, ":$key")) {
                    $sql = \str_replace(":$key", $formattedValue, $sql);
                }
            }

            return $sql;
        }

        $parts = \explode('?', $sql);
        $finalSql = \array_shift($parts);

        foreach ($params as $key => $value) {
            $type = $types[$key] ?? $this->detectType($value);
            $formattedValue = $this->formatValue($value, $type, $platform);
            $finalSql .= $formattedValue . (\array_shift($parts) ?? '');
        }

        return $finalSql;
    }

    private function formatValue($value, ?string $type, AbstractPlatform $platform): string
    {
        if (null === $value) {
            return 'NULL';
        }

        if (Types::SIMPLE_ARRAY === $type && \is_array($value)) {
            $doctrineType = Type::getType($type);
            $converted = $doctrineType->convertToDatabaseValue($value, $platform);

            return $platform->quoteStringLiteral($converted);
        }

        if (\is_array($value)) {
            $elements = \array_map(
                fn($v) => $this->formatValue($v, null, $platform),
                $value
            );

            return \sprintf('(%s)', \implode(',', $elements));
        }

        if (null !== $type && Type::hasType($type)) {
            $doctrineType = Type::getType($type);
            $value = $doctrineType->convertToDatabaseValue($value, $platform);
        }

        if (\is_bool($value)) {
            return $value ? 'TRUE' : 'FALSE';
        }

        if (\is_numeric($value)) {
            return (string) $value;
        }

        return $platform->quoteStringLiteral((string) $value);
    }

    private function detectType($value): ?string
    {
        if (null === $value) {
            return null;
        }

        if (\is_int($value)) {
            return Types::INTEGER;
        }

        if (\is_float($value)) {
            return Types::FLOAT;
        }

        if (\is_bool($value)) {
            return Types::BOOLEAN;
        }

        if ($value instanceof \DateTimeImmutable) {
            return Types::DATETIME_IMMUTABLE;
        }

        if ($value instanceof \DateTimeInterface) {
            return Types::DATETIME_MUTABLE;
        }

        if (\is_string($value)) {
            if (
                \preg_match(
                    '/^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
                    $value
                )
            ) {
                return Types::GUID;
            }

            return Types::STRING;
        }

        if (\is_array($value)) {
            return Types::SIMPLE_ARRAY;
        }

        if (\is_resource($value)) {
            return Types::BLOB;
        }

        if (\is_object($value) && \method_exists($value, '__toString')) {
            return Types::STRING;
        }

        return Types::STRING;
    }
}
