<?php

namespace Dzion\Core\Request\SymfonyRequest;

use Dzion\Core\Request\RequestInterface;
use Dzion\Core\Validation\Rakit\Validator;
use Symfony\Component\HttpFoundation\{
    Request as SymfonyRequest
};

class Request extends SymfonyRequest implements RequestInterface
{

    protected Validator $validation;

    public function __construct()
    {
        parent::__construct($_GET, $_POST, [], $_COOKIE, $_FILES, $_SERVER);

        $this->validation = new Validator();
    }

    public function getParsedBody() : array {
        return $this->all();
    }

    public function all() : array {
        $data = $this->request->all();
        if(empty($data)) {
            $data = (array)json_decode($this->getContent(), true);
        }
        return $data;
    }

}
