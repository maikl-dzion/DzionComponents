<?php

namespace Dzion\Core\Logger;

interface LoggerInterface
{
    public function log(string $level, mixed $message) : mixed;
}
