<?php

namespace Dzion\DDD\RolePermission\Application\UseCase;

use Dzion\DDD\RolePermission\Application\Dto\AttachPermissionDto;
use Dzion\DDD\RolePermission\Application\Dto\AttachToUserDto;
use Dzion\DDD\RolePermission\Domain\Entity\Role;

class RoleUseCase extends BaseCrudUseCase
{

    protected mixed $entity = Role::class;

    public function attachPermission(AttachPermissionDto $dto): mixed
    {
        return $this->repository->attachPermission([
            'role_id' => $dto->role_id,
            'permission_id' => $dto->permission_id,
        ]);
    }

    public function detachPermission(int $id): mixed
    {
        return $this->repository->detachPermission($id);
    }

    public function attachToUser(AttachToUserDto $dto): mixed
    {
        return $this->repository->attachToUser([
            'user_id' => $dto->user_id,
            'role_id' => $dto->role_id,
        ]);
    }

    public function detachUser(int $id): mixed
    {
        return $this->repository->detachUser($id);
    }

}
