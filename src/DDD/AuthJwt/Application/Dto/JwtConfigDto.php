<?php


namespace Dzion\DDD\AuthJwt\Application\Dto;


class JwtConfigDto
{

    public function __construct(
        public string $accessSecret,
        public string $refreshSecret,
        public string $accessExpiry,
        public string $refreshExpiry,
    ) {}

}
