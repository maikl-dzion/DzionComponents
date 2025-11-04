<?php

namespace Dzion\Core\AuthAccessService\Infrastructure\Repository;

use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\Eloquent\Model;
use Dzion\Core\AuthAccessService\Domain\Repository\CrudRepository;

class EloquentCrudRepository implements CrudRepository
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

    public function toArray(Model $user): array
    {
        return $user->toArray();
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

    public function attachPermission(array $data): mixed
    {
        return $this->insert('role_permission', $data);
    }

    public function detachPermission(int $int): mixed
    {
        return $this->getBuilder('role_permission')->delete($int);
    }

    public function attachToUser(array $data): mixed
    {
        return $this->insert('user_role', $data);
    }

    public function detachUser(int $int): mixed
    {
        return $this->getBuilder('user_role')->delete($int);
    }

    public function checkAccessRule(int $user_id, string $roleName, string $permName) : mixed
    {
        $query = "SELECT * FROM user_role
                  INNER JOIN roles ON roles.id = user_role.role_id
                  INNER JOIN role_permission ON role_permission.role_id = user_role.role_id
                  INNER JOIN permissions ON permissions.id = role_permission.role_id
                  WHERE user_id = ?
                  AND   roles.name = ?
                  AND   permissions.name = ? ";

        return Manager::select($query, [$user_id, $roleName, $permName]);
    }

}
