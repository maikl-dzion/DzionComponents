<?php

namespace Dzion\Core\Jwt;

interface JwtInterface
{
    public function create(mixed $data, mixed $key = null, mixed $head = null) : string;

    public function decode(string $token) : mixed;
}
