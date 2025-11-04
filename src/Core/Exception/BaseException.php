<?php

namespace Dzion\Core\Exception;

use Exception;
use Throwable;

class BaseException extends Exception implements ExceptionInterface
{

    public string $type = 'base_exception';

    public function __construct(string $message, int $code = 0, ?Throwable $previous = null, public mixed $data = null) {

        parent::__construct($message, $code, $previous);

    }

    public function __toString() {
        return __CLASS__ . ": [{$this->code}]: {$this->message}\n";
    }

    public function getData() : mixed {
        return $this->data;
    }

}
