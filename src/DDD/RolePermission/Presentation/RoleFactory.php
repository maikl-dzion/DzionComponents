<?php

namespace Dzion\DDD\RolePermission\Presentation;

use Dzion\DDD\RolePermission\Application\UseCase\RoleUseCase;
use Dzion\DDD\RolePermission\Infrastructure\Repository\EloquentCrudRepository;
use Dzion\Models\Eloquent\Role as EloquentRole;

class RoleFactory
{

    public static function factory() : RoleUseCase {
        return new RoleUseCase(
            new EloquentCrudRepository(
                new EloquentRole
            ),
        );
    }

}
