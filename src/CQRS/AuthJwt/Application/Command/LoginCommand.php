<?php

namespace Dzion\CQRS\AuthJwt\Application\Command;

use Dzion\CQRS\AuthJwt\ValueObject\UserCredentials;

class LoginCommand
{

    public function __construct(
        public UserCredentials $credentials
    ) {}

}
