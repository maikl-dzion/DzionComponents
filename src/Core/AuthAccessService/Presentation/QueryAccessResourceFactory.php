<?php

namespace Dzion\Core\AuthAccessService\Presentation;

use Dzion\Core\AuthAccessService\Infrastructure\Repository\EloquentCrudRepository;
use Dzion\Models\Eloquent\User;

class QueryAccessResourceFactory
{

    public static function factory() : EloquentCrudRepository {
        return new EloquentCrudRepository(
            new User
        );
    }

    public static function getResources() : array {

        $factory = self::factory();

        return [
           'users' => $factory->getBuilder('users')->get(),
           'roles' => $factory->getBuilder('roles')->get(),
           'permissions' => $factory->getBuilder('permissions')->get(),
           'user_role' => $factory->getBuilder('user_role')->get(),
           'role_permission' => $factory->getBuilder('role_permission')->get(),
        ];
    }
}
