<?php


namespace Dzion\DDD\Role\Application\Commands\Command;


class CreateRoleCommand
{
    public function __construct(
        public string $name,
        public string $type
    )
    {}
}
