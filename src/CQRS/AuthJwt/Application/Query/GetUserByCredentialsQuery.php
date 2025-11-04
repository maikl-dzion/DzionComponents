<?php

namespace Dzion\CQRS\AuthJwt\Application\Query;

use Dzion\CQRS\AuthJwt\ValueObject\UserCredentials;

class GetUserByCredentialsQuery
{

    public function __construct(
        public UserCredentials $credentials
    ) {}

}
