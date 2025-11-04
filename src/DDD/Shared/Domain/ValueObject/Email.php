<?php

namespace Dzion\DDD\Shared\Domain\ValueObject;

use Dzion\Core\Exception\FormValidateException;

class Email
{

    protected string $value;

    public function __construct(string $email)
    {

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = sprintf('"%s" недействительный адрес электронной почты', $email);
            throw new FormValidateException($message,
                0, null, ['email', $message]
            );
        }

        $this->value = $email;
    }

    public function __toString()
    {
        return $this->value;
    }

}
