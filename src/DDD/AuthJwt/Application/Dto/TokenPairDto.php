<?php


namespace Dzion\DDD\AuthJwt\Application\Dto;

class TokenPairDto
{
    public function __construct(
        public string $accessToken,
        public string $refreshToken
    ) {}
}
