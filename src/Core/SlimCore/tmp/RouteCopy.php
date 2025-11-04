<?php

namespace Dzion\Core\SlimApp;

use Slim\App;
use Slim\Routing\RouteCollectorProxy as RouteGroup;

class Route
{

    protected static App $app;

    public static function create(App $app)
    {
        self::$app = $app;
    }

    public static function app() : App
    {
        return self::$app;
    }

    public static function run()
    {
        self::$app->run();
    }

    public static function get(string $pattern, mixed $callable)
    {
        self::$app->get($pattern, $callable);
    }

    public static function post(string $pattern, mixed $callable)
    {
        self::$app->post($pattern, $callable);
    }

    public static function put(string $pattern, mixed $callable)
    {
        self::$app->put($pattern, $callable);
    }

    public static function delete(string $pattern, mixed $callable)
    {
        self::$app->delete($pattern, $callable);
    }

    public static function patch(string $pattern, mixed $callable)
    {
        self::$app->patch($pattern, $callable);
    }

    public static function group(string $pattern, mixed $callable)
    {
        self::$app->group($pattern, $callable);
    }

    public static function middleware(mixed $middleware)
    {
        self::$app->add($middleware);
    }

    public static function controller(string $pattern, mixed $controller)
    {
        self::$app->any($pattern . '[/{action}]', function ($request, $response, $args) use ($controller) {
            $action = $args['action'] ?? 'index';
            $controllerInstance = new $controller();
            return $controllerInstance->$action($request, $response, $args);
        });
    }

    public static function resource($pattern, $controller)
    {
        self::$app->get($pattern, $controller . ':index');
        self::$app->get($pattern . '/create', $controller . ':create');
        self::$app->post($pattern, $controller . ':store');
        self::$app->get($pattern . '/{id}', $controller . ':show');
        self::$app->get($pattern . '/{id}/edit', $controller . ':edit');
        self::$app->put($pattern . '/{id}', $controller . ':update');
        self::$app->delete($pattern . '/{id}', $controller . ':destroy');
    }

    public static function __callStatic($method, $arguments) {
        return call_user_func_array([self::$app, $method], $arguments);
    }

}
