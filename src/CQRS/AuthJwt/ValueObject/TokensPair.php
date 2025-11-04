<?php

namespace Dzion\CQRS\AuthJwt\ValueObject;

class TokensPair
{

    public function __construct(
        public string $accessToken,
        public string $refreshToken
    ) {}

}
