<?php

namespace Dzion\DDD\User\Application\Dto;

use Dzion\Core\Exception\FormValidateException;
use Dzion\DDD\User\Domain\ValueObject\Email;
use Dzion\DDD\User\Domain\ValueObject\Name;
use Dzion\DDD\User\Domain\ValueObject\Password;
use Exception;

class CreateUserDto
{

    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $password_confirmation
    ) {

        if ($this->password != $this->password_confirmation) {
            $message = 'Пароли не совпадают';
            throw new FormValidateException($message, 0, null, ['password', $message]);
        }

        $this->password = password_hash($this->password, PASSWORD_DEFAULT);
    }
}
