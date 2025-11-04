<?php

namespace Dzion\Core\AuthAccessService\Application\UseCase;

use Dzion\Core\AuthAccessService\Domain\Entity\Permission;

class PermissionUseCase extends BaseCrudUseCase
{

    protected mixed $entity = Permission::class;

}
