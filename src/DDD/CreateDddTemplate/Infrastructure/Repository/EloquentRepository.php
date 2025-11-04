<?php

namespace Dzion\DDD\CreateDddTemplate\Infrastructure\Repository;

use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\Eloquent\Model;

use Dzion\DDD\CreateDddTemplate\Domain\Repository\RepositoryInterface;

class EloquentRepository implements RepositoryInterface
{

    public function __construct(
        protected Model $model
    )
    {}

    public function get(mixed $query = null): mixed
    {
        $model = ($query) ? $this->model->where($query) : $this->model;

        return $model->get();
    }

    public function show(int $id): mixed
    {
        return $this->model->findOrFail($id);
    }

    public function store(mixed $data): mixed
    {
        return $this->model->create($data);
    }

    public function update(int $id, mixed $data): mixed
    {
        return $this->model->where('id', $id)->update($data);
    }

    public function destroy(int $id): mixed
    {
        return $this->model->destroy($id);
    }

    public function findBy(string $fname, string $value): mixed
    {
        return $this->model->where([$fname => $value])->first();
    }

    public function toArray(): array
    {
        return $this->model->toArray();
    }

    public function getBuilder(string $table) : mixed
    {
        return Manager::table($table);
    }

    protected function insert(string $table, mixed $data, string $fname = 'id') : mixed
    {
        $capsule = $this->getBuilder($table);
        $item = (array)$capsule->where($data)->first();
        return (empty($item[$fname])) ? $capsule->insert($data) : false;
    }
}
