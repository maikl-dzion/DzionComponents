<?php

namespace Dzion\CQRS\AuthJwt\ValueObject;

class UserCredentials
{

    public function __construct(
        public string $email,
        public string $password
    ) {}

}
