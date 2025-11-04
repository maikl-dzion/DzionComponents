<?php

namespace Dzion\Core\Router;

use ErrorException;
use Exception;

class Router
{
    protected static RouterInterface $router;

    public static function getInstance(RouterInterface $router): void
    {
        if(empty(self::$router)) {
            self::$router = $router;
        }
    }

    public static function getRouter() : RouterInterface
    {
        return self::$router;
    }

    public static function route() : mixed
    {
        return self::$router->getRouter();
    }

    public static function run() : mixed
    {
        try {

            $response = self::$router->run();

        } catch (Exception $exception) {

            throw new ErrorException(
                $exception->getMessage(),
                $exception->getCode(),
                1,
                $exception->getFile(),
                $exception->getLine()
            );
        }

        return $response;
    }
}
