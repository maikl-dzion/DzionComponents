<?php

namespace Dzion\DDD\AuthJwt\Infrastructure\Service;

use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Dzion\DDD\AuthJwt\Application\Dto\JwtConfigDto;
use Dzion\DDD\AuthJwt\Application\Dto\TokenPairDto;
use Dzion\DDD\AuthJwt\Domain\Repository\JwtServiceInterface;

class JwtService implements JwtServiceInterface
{

    public function __construct(protected JwtConfigDto $config)
    {
    }

    public function generateTokens(mixed $payload): TokenPairDto
    {
        $accessToken = $this->generateAccessToken($payload);
        $refreshToken = $this->generateRefreshToken($payload);

        return new TokenPairDto(accessToken: $accessToken, refreshToken: $refreshToken);
    }

    public function generateAccessToken(mixed $payload) : string
    {
        $payload = [
            'data' => $payload,
            'exp' => time() + $this->config->accessExpiry,
            'iat' => time(),
            'type' => 'access'
        ];

        return JWT::encode($payload, $this->config->accessSecret, 'HS256');
    }

    public function generateRefreshToken(mixed $payload): string
    {
        $payload = [
            'data' => $payload,
            'exp' => time() + $this->config->refreshExpiry,
            'iat' => time(),
            'type' => 'refresh'
        ];

        return JWT::encode($payload, $this->config->refreshSecret, 'HS256');
    }

    public function validateAccessToken(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->config->accessSecret, 'HS256'));
            return (array)$decoded;
        } catch (Exception $err) {
            return [
                'error' => [
                    'message' => $err->getMessage(),
                ]
            ];
        }
    }

    public function validateRefreshToken(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->config->refreshSecret, 'HS256'));
            return (array)$decoded;
        } catch (Exception $err) {
            return [
                'error' => [
                    'message' => $err->getMessage(),
                ]
            ];
        }
    }
}
