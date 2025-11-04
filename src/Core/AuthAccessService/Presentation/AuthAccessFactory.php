<?php

namespace Dzion\Core\AuthAccessService\Presentation;

use Dzion\Core\AuthAccessService\Infrastructure\Repository\EloquentCrudRepository;
use Dzion\Core\AuthAccessService\Application\UseCase\{
    UserUseCase,
    RoleUseCase,
    PermissionUseCase
};

use Dzion\Core\AuthAccessService\Infrastructure\Models\Eloquent\{
    User,
    Role,
    Permission,
};

class AuthAccessFactory
{

    public static AuthAccessFactory | null $instance = null;

    public static function factory() : mixed {
        return self::getInstance();
    }

    public static function getInstance() : self
    {
        if ( empty(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function user() : UserUseCase
    {
        return new UserUseCase(
            new EloquentCrudRepository(
                new User
            ),
        );
    }

    public function role() : RoleUseCase
    {
        return new RoleUseCase(
            new EloquentCrudRepository(
                new Role
            ),
        );
    }

    public function permission() : PermissionUseCase
    {
        return new PermissionUseCase(
            new EloquentCrudRepository(
                new Permission
            ),
        );
    }

    public static function getAccessResources() : array {

        $repository = new EloquentCrudRepository(
            new User
        );

        return [
            'users'       => $repository->getBuilder('users')->get(),
            'roles'       => $repository->getBuilder('roles')->get(),
            'permissions' => $repository->getBuilder('permissions')->get(),
            'user_role'   => $repository->getBuilder('user_role')->get(),
            'role_permission' => $repository->getBuilder('role_permission')->get(),
        ];
    }

}
