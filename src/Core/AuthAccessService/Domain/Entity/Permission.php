<?php

namespace Dzion\Core\AuthAccessService\Domain\Entity;

use Exception;

class Permission
{

    public function __construct(
        public string $name,
        public string $title,
        public string | null $guard_name = null,
        public string | null $type = null,
        public int $active = 1,
    )
    {
        if(!$this->name) {
            throw new Exception('Поля имя обязательное');
        }

        if(!$this->title) {
            $this->title = $this->name;
        }
    }

    public function create(): array
    {
        return [
            'name' => $this->name,
            'title' => $this->title,
            'guard_name' => $this->guard_name,
            'type' => $this->type,
            'active' => $this->active,
        ];
    }

}
