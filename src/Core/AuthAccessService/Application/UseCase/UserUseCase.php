<?php

namespace Dzion\Core\AuthAccessService\Application\UseCase;

use Dzion\Core\AuthAccessService\Application\Dto\AttachPermissionDto;
use Dzion\Core\AuthAccessService\Application\Dto\AttachToUserDto;
use Dzion\Core\AuthAccessService\Domain\Entity\User;

class UserUseCase extends BaseCrudUseCase
{

    protected mixed $entity = User::class;

}
