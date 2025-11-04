<?php

namespace Dzion\DDD\User\Application\UseCase\Auth;

use Dzion\Core\Jwt\JwtInterface;
use Dzion\DDD\User\Application\Dto\AuthDto;
use Dzion\DDD\User\Domain\Entity\Auth;
use Dzion\DDD\User\Domain\Repository\UserRepository;

class LoginUseCase
{

    protected Auth $auth;

    public function __construct(
        protected UserRepository $repository,
        protected JwtInterface $jwt
    )
    {}

    public function handle(AuthDto $authDto) : array {

        $auth = new Auth($authDto->email, $authDto->password);

        $user = $this->repository->findByEmail($auth->getEmail());

        if(empty($user))  {
            return $this->getResponse(error: ['message' => 'Не найден такой пользователь']);
        }

        $user = $this->repository->userToArray($user);

        if(!$auth->passwordVerify($user['password'])) {
            return $this->getResponse(error: ['message' => 'Неправильный логин или пароль']);
        }

        $token = $this->jwt->create($user);

        return $this->getResponse($user, $token);
    }

    protected function getResponse(
        mixed  $user = null,
        string $token = '',
        mixed  $error = null
    ) : array {
        return ['user' => $user, 'token' => $token, 'error' => $error];
    }

}
