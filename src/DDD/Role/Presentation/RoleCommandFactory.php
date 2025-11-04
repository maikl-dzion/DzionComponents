<?php

namespace Dzion\DDD\Role\Presentation;

use Dzion\DDD\Shared\Infrastructure\Repository\EloquentRepository;
use Dzion\DDD\Shared\Application\Commands\CommandBus;
use Dzion\DDD\Role\Application\Commands\Command\CreateRoleCommand;
use Dzion\DDD\Role\Application\Commands\Handler\CreateRoleCommandHandler;
use Dzion\Models\Eloquent\Role;

class RoleCommandFactory
{

    public CommandBus $commandBus;

    public function __construct()
    {
        $this->init();
    }

    public function init() : void {

        $this->commandBus = new CommandBus();

        $this->commandBus->register([
            CreateRoleCommand::class => new CreateRoleCommandHandler(
                new EloquentRepository(new Role)
            )
        ]);

    }

}
