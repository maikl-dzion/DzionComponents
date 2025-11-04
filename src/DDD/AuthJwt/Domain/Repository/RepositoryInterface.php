<?php

namespace Dzion\DDD\AuthJwt\Domain\Repository;

interface RepositoryInterface
{
    public function findByEmail(string $email) : array;

    public function show(int $id): array;
    
}
