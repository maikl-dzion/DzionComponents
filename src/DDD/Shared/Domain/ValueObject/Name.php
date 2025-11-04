<?php

namespace Dzion\DDD\Shared\Domain\ValueObject;

use Assert\AssertionFailedException;
use Dzion\Core\Exception\BaseException;
use Dzion\Core\Exception\FormValidateException;
use Exception;
use Assert\Assertion;

class Name
{

    public function __construct(protected string $value, int $length = 3)
    {

        // Assertion::notEmpty($name, 'Имя не может быть пустым!');

//        try {
//            Assertion::integer($name, "The pressure of gas is measured in integers.");
//        } catch(AssertionFailedException $exception) {
//            $exception->getValue(); // the value that caused the failure
//            $exception->getConstraints(); // the additional constraints of the assertion.
//        }

        if (!$this->value) {
            $message = 'Имя не может быть пустым!';
            throw new FormValidateException($message, 0, null, ['name', $message]);
        }

        if (strlen($this->value) < $length) {
            $message ='Имя должно быть не меньше ' .$length. ' символов!';
            throw new FormValidateException($message, 0, null, ['name', $message]);
        }

    }

    public function __toString()
    {
        return $this->value;
    }

}
