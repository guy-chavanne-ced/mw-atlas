<?php

namespace App\Service\Learning360;

class ApiLogger
{
    private string $logFile;

    public function __construct(string $logPath)
    {
        $this->logFile = $logPath;
    }

    public function log(string $message): void
    {
        $entry = sprintf("[%s] %s\n", (new \DateTime())->format('Y-m-d H:i:s'), $message);
        file_put_contents($this->logFile, $entry, FILE_APPEND);
    }
}
