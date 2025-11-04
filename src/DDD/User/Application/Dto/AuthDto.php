<?php

namespace Dzion\DDD\User\Application\Dto;

use Dzion\DDD\User\Domain\ValueObject\Email;
use Dzion\DDD\User\Domain\ValueObject\Password;

class AuthDto
{

    public function __construct(
        public Email $email,
        public Password $password
    ) {
    }

}
