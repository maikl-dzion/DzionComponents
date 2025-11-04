<?php

namespace Dzion\DDD\RolePermission\Presentation;

use Dzion\DDD\RolePermission\Application\UseCase\PermissionUseCase;
use Dzion\DDD\RolePermission\Infrastructure\Repository\EloquentCrudRepository;
use Dzion\Models\Eloquent\Permission as EloquentPermission;

class PermissionFactory
{

    public static function factory() : PermissionUseCase {
        return new PermissionUseCase(
            new EloquentCrudRepository(
                new EloquentPermission
            ),
        );
    }

}
