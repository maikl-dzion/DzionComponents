<?php

namespace Dzion\DDD\Shared\Domain\ValueObject;

use Dzion\Core\Exception\FormValidateException;

class Password
{

    public function __construct(protected string $value)
    {

        if (!$this->value) {
            $message = 'Пароль не может быть пустым';
            throw new FormValidateException($message, 0, null, ['password', $message]);
        }
    }

    public function __toString()
    {
        return $this->value;
    }

    public function value()
    {
        return $this->value;
    }

}
