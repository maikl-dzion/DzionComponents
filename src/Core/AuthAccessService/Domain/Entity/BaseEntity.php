<?php

namespace Dzion\Core\AuthAccessService\Domain\Entity;

interface BaseEntity
{
    public function create(): array;

    public function update(): array;
}
