<?php

namespace Dzion\DDD\RolePermission\Application\UseCase;

use Dzion\DDD\RolePermission\Domain\Entity\Permission;

class PermissionUseCase extends BaseCrudUseCase
{

    protected mixed $entity = Permission::class;

}
