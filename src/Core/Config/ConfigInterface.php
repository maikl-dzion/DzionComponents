<?php

namespace Dzion\Core\Config;

interface ConfigInterface
{

    public function set(mixed $key, mixed $data) : void;

    public function get(mixed $key, mixed $default = null) : mixed;

    public function has(mixed $key) : mixed;

}
