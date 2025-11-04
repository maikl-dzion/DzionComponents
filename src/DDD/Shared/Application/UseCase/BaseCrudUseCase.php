<?php

namespace Dzion\DDD\Shared\Application\UseCase;

use Dzion\Core\Hydrator\ReflectionHydrator;
use Dzion\DDD\Shared\Domain\Repository\CrudRepositoryInterface;

class BaseCrudUseCase
{

    protected mixed $entity;

    public function __construct(
        protected CrudRepositoryInterface $repository,
    )
    {
    }

    public function get(mixed $query = null) : mixed
    {
        return $this->repository->get($query);
    }

    public function show(int $id) : mixed
    {
        return $this->repository->show($id);
    }

    public function store(mixed $data): mixed
    {

        $model = (new ReflectionHydrator())->hydrate($data, $this->entity);

        return $this->repository->store($model->create());
    }

    public function update(int $id, mixed $data): mixed
    {

        $model = (new ReflectionHydrator())->hydrate($data, $this->entity);

        return $this->repository->update($id, $model->update());
    }

    public function destroy(int $id): mixed
    {
        return $this->repository->destroy($id);
    }

    public function setEntity(mixed $entity): mixed
    {
        $this->entity = $entity;

        return $this;
    }
}
