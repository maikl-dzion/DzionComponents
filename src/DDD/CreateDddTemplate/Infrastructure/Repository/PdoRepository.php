<?php

namespace Dzion\DDD\CreateDddTemplate\Infrastructure\Repository;

use Dzion\DDD\CreateDddTemplate\Domain\Repository\RepositoryInterface;

use PDO;

class PdoRepository implements RepositoryInterface
{

    public function __construct(
        protected PDO $connection,
        protected string $table
    )
    {}

    public function findBy(string $fname, string $value): array
    {
        $stmt = $this->connection->prepare("
            SELECT * FROM users WHERE {$fname} = :{$fname}
        ");

        $stmt->execute([':' . $fname => $value]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user;
    }

    public function show(int $id): array
    {
        $stmt = $this->connection->prepare("
            SELECT * FROM {$this->table} WHERE id = :id
        ");

        $stmt->execute([':id' => $id]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user;
    }
}
