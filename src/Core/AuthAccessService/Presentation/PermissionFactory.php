<?php

namespace Dzion\Core\AuthAccessService\Presentation;

use Dzion\Core\AuthAccessService\Application\UseCase\PermissionUseCase;
use Dzion\Core\AuthAccessService\Infrastructure\Repository\EloquentCrudRepository;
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
