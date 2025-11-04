<?php

namespace Dzion\DDD\User\Domain\Repository;

interface UserRepository
{

    public function create(mixed $data) : mixed;

    public function findByEmail(string $email): mixed;

}
