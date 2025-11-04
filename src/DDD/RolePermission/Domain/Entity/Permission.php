<?php

namespace Dzion\DDD\RolePermission\Domain\Entity;

class Permission implements BaseEntity
{

    public function __construct(
        public string $name,
        public string $title,
        public string | null $guard_name = null,
        public string | null $type = null,
        public int $active = 1,
    )
    {
    }

    public function toArray() : array {
        return [
            'name' => $this->name,
            'title' => $this->title,
            'guard_name' => $this->guard_name,
            'type' => $this->type,
            'active' => $this->active,
        ];
    }

    public function create(): array
    {
        return $this->toArray();
    }

    public function update(): array
    {
        return $this->toArray();
    }
}
