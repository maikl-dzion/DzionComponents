<?php

namespace Dzion\CQRS\AuthJwt\Infrastructure\Repository;

class UserRepository
{
    private \PDO $connection;

    public function __construct(\PDO $connection)
    {
        $this->connection = $connection;
    }

    public function findByCredentials(string $email, string $password): ?array
    {
        $stmt = $this->connection->prepare("
            SELECT id, email, password, role FROM users WHERE email = :email
        ");

        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }

        return null;
    }

    public function findById(int $userId): ?array
    {
        $stmt = $this->connection->prepare("
            SELECT id, email, role FROM users WHERE id = :id
        ");

        $stmt->execute([':id' => $userId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }
}
