<?php

namespace Dzion\DDD\AuthJwt\Infrastructure\Repository;

use Dzion\DDD\AuthJwt\Domain\Repository\RepositoryInterface;

use PDO;

class PdoRepository implements RepositoryInterface
{

    public function __construct(
        protected PDO $connection
    )
    {}

    public function findByEmail(string $email): array
    {
        $stmt = $this->connection->prepare("
            SELECT * FROM users WHERE email = :email
        ");

        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user;
    }

    public function show(int $id): array
    {
        $stmt = $this->connection->prepare("
            SELECT * FROM users WHERE id = :id
        ");

        $stmt->execute([':id' => $id]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user;
    }
}
