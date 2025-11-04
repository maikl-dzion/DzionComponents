<?php

namespace Dzion\Services\User\Domain\Entity;

use Dzion\Services\User\Application\Dto\CreateUserDto;
use Dzion\Services\User\Domain\Repository\UserRepository;

class User
{

    public int $id;

    public string $name;

    public string $email;

    public string $password;

    public string $avatar;

    public function __construct()
    {}

    public function create(CreateUserDto $dto) : array {
        return [
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => $dto->password,
        ];
    }

}
