<?php

namespace Dzion\Core\AuthAccessService\Presentation;

use Dzion\Core\AuthAccessService\Application\UseCase\RoleUseCase;
use Dzion\Core\AuthAccessService\Infrastructure\Repository\EloquentCrudRepository;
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
