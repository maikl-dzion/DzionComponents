<?php

namespace Dzion\DDD\User\Application\UseCase;

use Dzion\Core\Jwt\JwtInterface;
use Dzion\DDD\User\Application\Dto\CreateUserDto;
use Dzion\DDD\User\Domain\Repository\UserRepository;

class CreateUserUseCase
{

    public function __construct(
        protected UserRepository $repository,
        protected JwtInterface $jwt
    )
    {}

    public function handle(CreateUserDto $createDto) : array {

        $user = $this->repository->create([
            'name' => $createDto->name,
            'email' => $createDto->email,
            'password' => $createDto->password,
        ]);

        if(empty($user))  {
            return $this->getResponse(error: ['message' => 'Не удалось создать пользователя']);
        }

        $data = $this->repository->userToArray($user);

        $token = $this->jwt->create($data);

        return $this->getResponse($data, $token);
    }

    protected function getResponse(
        mixed  $user = null,
        string $token = '',
        mixed  $error = null
    ) : array {
        return ['user' => $user, 'token' => $token, 'error' => $error];
    }
}
