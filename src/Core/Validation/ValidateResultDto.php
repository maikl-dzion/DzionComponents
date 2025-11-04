<?php

namespace Dzion\Core\Validation;

class ValidateResultDto
{
    public function __construct(
        public mixed $data,
        public bool $status,
        public mixed $errors = null
    )
    {
    }
}
