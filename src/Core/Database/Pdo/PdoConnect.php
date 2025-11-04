<?php

namespace Dzion\Core\Database\Pdo;

use Dzion\Core\Database\Dto\DbConfigDto;
use PDO;

class PdoConnect
{
    protected PDO $pdo;

    public function __construct(
        protected DbConfigDto $config
    )
    {
        $this->connection();
    }

    public function __call(string $method, array $args): mixed
    {
        return $this->pdo->{$method}(...$args);
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }

    public function connection(): void
    {

        $dsn = "{$this->config->driver}:host={$this->config->host};dbname={$this->config->database};charset={$this->config->charset}";

        $this->pdo = new PDO($dsn, $this->config->username, $this->config->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

    }

}
