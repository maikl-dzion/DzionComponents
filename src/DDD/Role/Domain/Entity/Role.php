<?php

namespace Dzion\DDD\Role\Domain\Entity;

class Role
{
    public function __construct(
        protected string $name,
        protected string $type
    )
    {}

    public function toArray() : array
    {
        return [
           'name' => $this->name,
           'type' => $this->type,
        ];
    }

}
