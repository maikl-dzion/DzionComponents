<?php

namespace Dzion\Core\AuthService\AuthSentinel\Dto;

class CreateDto
{

    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $password_confirmation,
    )
    {
        if(!$password || !$password_confirmation || $password != $password_confirmation) {
            throw new \Exception('Не задан пароль или не совпадает подтверждение пароля');
        }
    }

}
