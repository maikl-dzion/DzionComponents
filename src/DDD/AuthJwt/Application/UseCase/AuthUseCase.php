<?php

namespace Dzion\DDD\AuthJwt\Application\UseCase;

use Dzion\DDD\AuthJwt\Application\Dto\AuthDto;
use Dzion\DDD\AuthJwt\Domain\Repository\JwtServiceInterface;
use Dzion\DDD\AuthJwt\Domain\Repository\RepositoryInterface;

class AuthUseCase
{

    public function __construct(
        protected RepositoryInterface $repository,
        protected JwtServiceInterface $jwtService
    )
    {}

    public function login(AuthDto $dto) : array
    {

        $user = $this->repository->findByEmail($dto->email);

        if(empty($user['id']) || empty($user['password'])) {
            return $this->setError(['message' => 'Invalid credentials', 'code' => 401]);
        }

        if (!password_verify($dto->password, $user['password'])) {
            return $this->setError(['message' => 'Invalid credentials', 'code' => 401]);
        }

        $tokens = $this->jwtService->generateTokens($user); // Генерация токенов

        return [
            'access_token' => $tokens->accessToken,
            'refresh_token' => $tokens->refreshToken,
            'expires_in' => time() + 3600,
            'user' => $user,
        ];
    }

    public function refresh(string $refreshToken) : array
    {

        $payload = $this->jwtService->validateRefreshToken($refreshToken);

        if (empty($payload['data'])) {
            return $this->setError(['message' => $payload['error'], 'code' => 401]);
        }

        $data = $payload['data'];

        $user = $this->repository->show($data->id);

        if (empty($user)) {
            return $this->setError(['message' => 'User not found', 'code' => 403]);
        }

        $tokens = $this->jwtService->generateTokens($user); // Генерация токенов

        return [
            'access_token' => $tokens->accessToken,
            'refresh_token' => $tokens->refreshToken,
            'expires_in' => time() + 3600,
            'user' => $user,
        ];
    }

    public function checkAuth(string $accessToken) : array
    {

        $payload = $this->jwtService->validateAccessToken($accessToken);

        if (empty($payload['data'])) {
            return $this->setError(['message' => $payload['error'], 'code' => 401]);
        }

        $data = $payload['data'];

        $user = $this->repository->show($data->id);

        if (empty($user)) {
            return $this->setError(['message' => 'User not found', 'code' => 403]);
        }

        return ['user' => $user,];
    }

    protected function setError(array $data) : array {
        return ['error' => $data];
    }
}
