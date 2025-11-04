<?php

namespace Dzion\Core\SlimApp;

use Slim\Routing\RouteCollectorProxy;

class Group
{

    protected static RouteCollectorProxy $group;

    public static function create(RouteCollectorProxy $group)
    {
        self::$group = $group;
    }

    public static function getGroup() : RouteCollectorProxy
    {
        return self::$group;
    }


    public static function get(string $pattern, mixed $callable)
    {
        self::$group->get($pattern, $callable);
    }

    public static function post(string $pattern, mixed $callable)
    {
        self::$group->post($pattern, $callable);
    }

    public static function put(string $pattern, mixed $callable)
    {
        self::$group->put($pattern, $callable);
    }

    public static function delete(string $pattern, mixed $callable)
    {
        self::$group->delete($pattern, $callable);
    }

    public static function patch(string $pattern, mixed $callable)
    {
        self::$group->patch($pattern, $callable);
    }

    public static function group(string $pattern, mixed $callable)
    {
        self::$group->group($pattern, $callable);
    }

    public static function middleware(mixed $middleware)
    {
        self::$group->add($middleware);
    }

    public static function controller(string $pattern, mixed $controller)
    {
        self::$group->any($pattern . '[/{action}]', function ($request, $response, $args) use ($controller) {
            $action = $args['action'] ?? 'index';
            $controllerInstance = new $controller();
            return $controllerInstance->$action($request, $response, $args);
        });
    }

    public static function resource($pattern, $controller)
    {
        self::$group->get($pattern, $controller . ':index');
        self::$group->get($pattern . '/create', $controller . ':create');
        self::$group->post($pattern, $controller . ':store');
        self::$group->get($pattern . '/{id}', $controller . ':show');
        self::$group->get($pattern . '/{id}/edit', $controller . ':edit');
        self::$group->put($pattern . '/{id}', $controller . ':update');
        self::$group->delete($pattern . '/{id}', $controller . ':destroy');
    }

    public static function __callStatic($method, $arguments) {
        return call_user_func_array([self::$group, $method], $arguments);
    }

}
