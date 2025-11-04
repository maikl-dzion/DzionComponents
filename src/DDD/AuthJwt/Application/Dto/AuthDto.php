<?php

namespace Dzion\DDD\AuthJwt\Application\Dto;

class AuthDto
{

    public function __construct(
        public string $email,
        public string $password
    ) {
    }

}
