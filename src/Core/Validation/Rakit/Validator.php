<?php

namespace Dzion\Core\Validation\Rakit;

use Dzion\Core\Validation\ValidateResultDto;
use Dzion\Core\Validation\ValidationInterface;
use Rakit\Validation\Validator as RakitValidator;

class Validator implements ValidationInterface
{

    protected RakitValidator $validator;

    public function __construct()
    {
        $this->validator = new RakitValidator;
    }

    public function validate(mixed $data, array $rules, array $messages = []) :  ValidateResultDto
    {

        $validation = $this->validator->make($data, $rules);

        if(!empty($messages)) {
            $validation->setMessages($messages);
        }

        $validation->validate();

        $errors = ($validation->fails()) ? $validation->errors()->toArray() : null;

        return new ValidateResultDto(
            $data,
            ($errors == null) ? true : false,
            $errors
        );

    }
}
