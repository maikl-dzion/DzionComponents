<?php

namespace Dzion\DDD\UserProfile\Infrastructure\Repository\Eloquent;

use Dzion\DDD\Shared\Infrastructure\Repository\EloquentCrudRepository;
use Dzion\DDD\UserProfile\Domain\Repository\RepositoryInterface;
use Dzion\Models\Eloquent\User;
use Illuminate\Database\Eloquent\Model;

class EloquentRepository extends EloquentCrudRepository implements RepositoryInterface
{

    protected Model $model;

    public function __construct()
    {
        $this->model = new User;
    }

    public function updateAvatar(int $id, string $path): mixed
    {
        return $this->model->where('id', $id)->update(['avatar' => $path]);
    }
}
