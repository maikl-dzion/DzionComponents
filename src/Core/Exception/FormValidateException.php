<?php

namespace Dzion\Core\Exception;

use Exception;
use Throwable;

class FormValidateException extends BaseException {

    public string $type = 'validate_exception';

    public function getData() : array {
        return [
           'name' => !empty($this->data[0]) ? $this->data[0] :  null,
           'message' => !empty($this->data[1]) ? $this->data[1] : null,
        ];
    }

}
