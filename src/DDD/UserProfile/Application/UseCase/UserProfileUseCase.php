<?php

namespace Dzion\DDD\UserProfile\Application\UseCase;

use Dzion\DDD\UserProfile\Application\Dto\UpdateUserDto;
use Dzion\DDD\UserProfile\Domain\Repository\RepositoryInterface;

class UserProfileUseCase
{

    public function __construct(
        protected RepositoryInterface $repository
    )
    {
    }

    public function update(int $id, UpdateUserDto $dto): mixed
    {
        return $this->repository->update($id, [
            'name'  => $dto->name,
            'phone' => $dto->phone,
        ]);
    }

    public function get(string $query = ''): mixed
    {
        return $this->repository->get($query);
    }

    public function show(int $id): mixed
    {
        return $this->repository->show($id);
    }

    public function updateAvatar(int $id, string $path): mixed
    {
        return $this->repository->updateAvatar($id, $path);
    }
}
