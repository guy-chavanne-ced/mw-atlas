<?php

namespace App\Service\Learning360;

class SimulationLogEntry
{
    public function __construct(
        public readonly string $timestamp,
        public readonly string $type,
        public readonly string $name,
        public readonly string $igorUid,
        public readonly string $status,
        public ?string $endpoint = null,
        public ?string $method = null,
        public ?array $options = null,
    ) {
    }
}
