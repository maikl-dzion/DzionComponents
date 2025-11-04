<?php

namespace Dzion\DDD\Role\Application\Commands\Base;

use Exception;

class CommandBus
{

    private array $handlers = [];

    public function register(string $commandClass, object $handler): void
    {
        $this->handlers[$commandClass] = $handler;
    }

    public function dispatch(object $command): void
    {
        $class = get_class($command);
        if (!isset($this->handlers[$class])) {
            throw new Exception("No handler found for $class");
        }

        $this->handlers[$class]->handle($command);
    }

}
