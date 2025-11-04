<?php

namespace Dzion\DDD\User\Domain\Entity;

class Auth
{
    public function __construct(protected string $email, protected string $password)
    {
    }

    public function passwordVerify(string $password) : bool
    {
        return password_verify($this->password, $password);
    }

    public function getEmail() : string
    {
        return $this->email;
    }
}
