<?php

namespace Dzion\Core\SlimCore\Bootstrap\Facades;

use Exception;

abstract class Facade
{
    protected static $container;

    public static function setFacadeContainer($container)
    {
        static::$container = $container;
    }

    public static function getFacadeRoot()
    {
        return static::resolveFacadeInstance(static::getFacadeAccessor());
    }

    protected static function resolveFacadeInstance($name)
    {
        if (is_object($name)) {
            return $name;
        }

        if (isset(static::$container)) {
            return static::$container->make($name);
        }

        throw new Exception('Facade container not set');
    }

    protected static function getFacadeAccessor()
    {
        throw new Exception('Facade does not implement getFacadeAccessor method.');
    }

    public static function __callStatic($method, $args)
    {
        $instance = static::getFacadeRoot();

        if (!$instance) {
            throw new Exception('A facade root has not been set.');
        }

        return $instance->$method(...$args);
    }

}
