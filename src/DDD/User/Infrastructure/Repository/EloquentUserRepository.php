<?php

namespace Dzion\DDD\User\Infrastructure\Repository;

use Illuminate\Database\Eloquent\Model;
use Dzion\Models\Eloquent\User;
use Dzion\DDD\User\Domain\Repository\UserRepository;

class EloquentUserRepository implements UserRepository {

    protected Model $model;

    public function __construct()
    {
        $this->model = new User;
    }

    public function get()
    {
        return $this->model->all();
    }

    public function find(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(mixed $data) : mixed
    {
        return $this->model->create($data);
    }

    public function findByEmail(string $email) : mixed
    {
        return $this->model->where(['email' => $email])->first();
    }

    public function userToArray(Model $user) : array
    {
        return $user->toArray();
    }

    public function savePasswordResetCode(string $email, string | int $code) : mixed
    {
        return $this->model->where('email', $email)
               ->update(['password_reset_code' => $code]);
    }

    public function updateAvatar(mixed $data): mixed
    {
        // TODO: Implement changeAvatar() method.
    }
}
