<?php

namespace Dzion\DDD\RolePermission\Domain\Entity;

interface BaseEntity
{
    public function create(): array;

    public function update(): array;
}
