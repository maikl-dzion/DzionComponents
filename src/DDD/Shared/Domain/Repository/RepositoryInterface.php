<?php

namespace Dzion\DDD\Shared\Domain\Repository;

interface RepositoryInterface
{

    public function create(mixed $data) : mixed;

}
