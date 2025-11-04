<?php

namespace Dzion\DDD\Shared\Application\Commands;

use Exception;

class CommandBus
{

    private array $handlers = [];

    public function register(array $handlers): void
    {
        $this->handlers = array_merge($this->handlers, $handlers);
    }

    public function dispatch(object $command, string $method = 'handle') : mixed
    {
        $class = get_class($command);
        if (!isset($this->handlers[$class])) {
            throw new Exception("Не найден обработчик для $class");
        }

        return $this->handlers[$class]->$method($command);
    }

}
