<?php

namespace Dzion\Core\AuthAccessService\Domain\Entity;

use Exception;

class User
{

    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string | null $password_confirmation = null
    )
    {

        if(!$this->name) {
            throw new Exception('Поля имя обязательное');
        }

        if(!$this->email) {
            throw new Exception('Поля email обязательное');
        }

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email адрес '$email' не корректный .\n");
        }

    }

    public function create() : array
    {

        if($this->password !== $this->password_confirmation) {
            throw new Exception('Подтверждение пароля не совпадает');
        }

        $this->password = password_hash($this->password, PASSWORD_DEFAULT);

        return [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
        ];
    }

}
