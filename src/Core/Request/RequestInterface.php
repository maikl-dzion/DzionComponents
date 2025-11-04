<?php

namespace Dzion\Core\Request;

interface RequestInterface
{
    public function getParsedBody() : array;

    public function all() : array;
}
