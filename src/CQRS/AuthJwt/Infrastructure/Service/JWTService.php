<?php

namespace Dzion\CQRS\AuthJwt\Infrastructure\Service;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

use Dzion\CQRS\AuthJwt\ValueObject\TokensPair;

class JWTService
{
    private string $accessSecret;
    private string $refreshSecret;
    private int $accessExpiry;
    private int $refreshExpiry;

    public function __construct()
    {
        $config = include __DIR__ . '/../../../config/jwt.php';
        $this->accessSecret = $config['access_token']['secret'];
        $this->refreshSecret = $config['refresh_token']['secret'];
        $this->accessExpiry = $config['access_token']['expiry'];
        $this->refreshExpiry = $config['refresh_token']['expiry'];
    }

    public function generateTokens(int $userId, string $email, string $role): TokensPair
    {
        $accessToken = $this->generateAccessToken($userId, $email, $role);
        $refreshToken = $this->generateRefreshToken($userId, $email, $role);

        return new TokensPair($accessToken, $refreshToken);
    }

    private function generateAccessToken(int $userId, string $email, string $role): string
    {
        $payload = [
            'sub' => $userId,
            'email' => $email,
            'role' => $role,
            'exp' => time() + $this->accessExpiry,
            'iat' => time(),
            'type' => 'access'
        ];

        return JWT::encode($payload, $this->accessSecret, 'HS256');
    }

    private function generateRefreshToken(int $userId, string $email, string $role): string
    {
        $payload = [
            'sub' => $userId,
            'email' => $email,
            'role' => $role,
            'exp' => time() + $this->refreshExpiry,
            'iat' => time(),
            'type' => 'refresh'
        ];

        return JWT::encode($payload, $this->refreshSecret, 'HS256');
    }

    public function validateAccessToken(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->accessSecret, 'HS256'));
            return (array)$decoded;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function validateRefreshToken(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->refreshSecret, 'HS256'));
            return (array)$decoded;
        } catch (\Exception $e) {
            return null;
        }
    }
}
