<?php

namespace App\Service\Learning360;

class CsvLogger
{
    private string $file;
    private ?array $currentContext = null;

    public function __construct(string $file)
    {
        $this->file = $file;
        if (!file_exists($file)) {
            file_put_contents(
                $file,
                implode(';', [
                    'timestamp',
                    'type',
                    'name',
                    'igor_uid',
                    'status',
                    'endpoint',
                    'method',
                    'options'
                ]) . PHP_EOL
            );
        }
    }

    /**
     * @param array $context
     * @return void
     */
    public function setCurrentContext(array $context): void
    {
        $this->currentContext = $context;
    }

    /**
     * @return array|null
     */
    public function getCurrentContext(): ?array
    {
        return $this->currentContext;
    }

    /**
     * @param string $objectType
     * @param string $name
     * @param string $uid
     * @param string $status
     * @return void
     */
    public function addObjectInfo(string $objectType, string $name, string $uid, string $status): void
    {
        $this->setCurrentContext([
            'type' => $objectType,
            'name' => $name,
            'uid' => $uid,
            'status' => $status,
        ]);

        $this->writeLine([
            date('Y-m-d H:i:s'),
            $objectType,
            $name,
            $uid,
            $status,
            '',
            '',
            '',
            ''
        ]);
    }

    public function addSubObjectInfo(
        string $parentUid,
        string $objectType,
        string $name,
        string $status,
        string $endpoint,
        string $method,
        array $payload = []
    ): void {
        $context = $this->getCurrentContext();

        if ($context && $context['uid'] === $parentUid) {
            $this->writeLine([
                date('Y-m-d H:i:s'),
                $objectType,
                $name,
                $parentUid,
                $status,
                $endpoint,
                $method,
                !empty($payload) ? json_encode($payload, JSON_UNESCAPED_UNICODE) : ''
            ]);
        }
    }

    /**
     * @param string $endpoint
     * @param string $method
     * @param array $payload
     * @return void
     */
    public function addApiInfo(string $endpoint, string $method, array $payload = []): void
    {
        $context = $this->getCurrentContext() ?? [
            'type' => 'Unknown',
            'name' => 'Unknown',
            'uid' => 'unknown',
            'status' => 'Unknown',
        ];

        $this->writeLine([
            date('Y-m-d H:i:s'),
            $context['type'],
            $context['name'],
            $context['uid'],
            $context['status'],
            $endpoint,
            $method,
            !empty($payload) ? json_encode($payload, JSON_UNESCAPED_UNICODE) : ''
        ]);
    }

    /**
     * @param array $columns
     * @return void
     */
    private function writeLine(array $columns): void
    {
        file_put_contents($this->file, implode(";", $columns) . PHP_EOL, FILE_APPEND);
    }
}
