<?php

namespace Dzion\Core\AuthAccessService\Application\UseCase;

use Dzion\Core\AuthAccessService\Application\Dto\AttachPermissionDto;
use Dzion\Core\AuthAccessService\Application\Dto\AttachToUserDto;
use Dzion\Core\AuthAccessService\Domain\Entity\Role;
use Dzion\Core\AuthAccessService\Shared\Services\Hydrator\ReflectionHydrator;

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

    public function attachToUser(array $data): mixed
    {
        $dto = (new ReflectionHydrator())->hydrate($data, AttachToUserDto::class);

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
