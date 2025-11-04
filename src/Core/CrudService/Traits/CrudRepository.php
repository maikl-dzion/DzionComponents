<?php

namespace App\CrudService\Traits;

use App\CrudService\Interfaces\ModelInterface;
use Psr\Container\ContainerInterface;

trait CrudRepository
{

    protected ContainerInterface $app;

    protected ModelInterface $model;

    public int $limit = 100;

    public function __construct()
    {
    }

    public function create(array $data): mixed
    {
        return $this->model->create($data);
    }

    public function show(mixed $id): mixed
    {
        return $this->model->find($id);
    }

    public function destroy(mixed $id): mixed
    {
        $item = $this->model->find($id);
        return (!empty($item)) ? $item->delete() : false;
    }

    public function update(mixed $id, array $data): mixed
    {
        $item = $this->model->find($id);
        return (!empty($item)) ? $item->update($data) : false;
    }

    public function index(array $fields = []): mixed
    {
        return $this->model->paginate($this->limit);
    }

    public function setModel(ModelInterface $model): void
    {
        $this->model = $model;
    }

    public function setContainer(ContainerInterface $app): void
    {
        $this->app = $app;
    }
}
