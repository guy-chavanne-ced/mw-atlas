<?php

namespace App\Service\Ypareo;

use Doctrine\Common\EventManager;
use Doctrine\DBAL\Configuration;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Driver;
use Doctrine\DBAL\Driver\API\ExceptionConverter;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Platforms\SQLServerPlatform;

class YpareoConnection extends Connection
{
    private static ?self $instance = null;

    private function __construct()
    {
        $params = ['driver' => 'pdo_sqlsrv'];
        $config = new Configuration();
        $eventManager = new EventManager();

        $driver = new class implements Driver {
            public function connect(array $params): Driver\Connection
            {
                throw new \RuntimeException("No DB connection allowed.");
            }
            public function getDatabasePlatform(): AbstractPlatform
            {
                return new SQLServerPlatform();
            }
            public function getSchemaManager(Connection $conn, AbstractPlatform $platform)
            {
                throw new \RuntimeException("Schema not supported.");
            }
            public function getName(): string
            {
                return 'Ypareo';
            }
            public function getExceptionConverter(): ExceptionConverter
            {
                throw new \RuntimeException("Exception conversion not supported.");
            }
        };

        parent::__construct($params, $driver, $config, $eventManager);
    }

    public static function getInstance(): self
    {
        return self::$instance ??= new self();
    }
}
