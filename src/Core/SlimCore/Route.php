<?php

namespace Dzion\Core\SlimCore;

use Slim\App;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Routing\RouteCollectorProxy as RouteGroup;

class Route
{

    protected static App $app;

    private static RouteGroup|null $currentGroup;

    /**
     * Инициализация роутера
     */
    public static function create(App $app): void
    {
        self::$app = $app;

        self::$currentGroup = null;

    }

    // HTTP-методы ======================================================

    public static function get(string $path, mixed $handler): void
    {
        self::resolveRouter()->get($path, $handler);
    }

    public static function post(string $path, mixed $handler): void
    {
        self::resolveRouter()->post($path, $handler);
    }

    public static function put(string $path, mixed $handler): void
    {
        self::resolveRouter()->put($path, $handler);
    }

    public static function delete(string $path, mixed $handler): void
    {
        self::resolveRouter()->delete($path, $handler);
    }

    // Группы ===========================================================

    public static function group(string $prefix, callable $callback): void
    {
        self::resolveRouter()->group($prefix, function (RouteGroup $group) use ($callback) {

            $previousGroup = self::$currentGroup;

            self::$currentGroup = $group;

            $callback($group);

            self::$currentGroup = $previousGroup;

        });
    }

    // Middleware =======================================================

    public static function middleware(array $middleware, callable $callback): void
    {
        self::resolveRouter()->group('', $callback)->addMiddleware($middleware);
    }

    // Вспомогательные методы ===========================================

    private static function resolveRouter(): mixed
    {
        return self::$currentGroup ?? self::$app;
    }

    public static function app(): App
    {
        return self::$app;
    }

    public static function run(): void
    {
        self::$app->run();
    }

    public static function controller(string $pattern, mixed $controller): void
    {
        self::resolveRouter()->any($pattern . '[/{action}]', function (Request $request, Response $response, array $args) use ($controller) {
            $action = $args['action'] ?? 'index';
            $controllerInstance = new $controller();
            return $controllerInstance->$action($request, $response, $args);
        });
    }

    public static function resource(string $pattern, mixed $controller): void
    {

        self::resolveRouter()->get($pattern, [$controller, 'index']);
        self::resolveRouter()->post($pattern, [$controller, 'store']);
        self::resolveRouter()->get($pattern . '/create', [$controller, 'create']);
        self::resolveRouter()->get($pattern . '/{id}', [$controller, 'show']);
        self::resolveRouter()->get($pattern . '/{id}/edit', [$controller, 'edit']);
        self::resolveRouter()->put($pattern . '/{id}', [$controller, 'update']);
        self::resolveRouter()->delete($pattern . '/{id}', [$controller, 'destroy']);
    }

    public static function __callStatic(string $method, mixed $arguments): mixed
    {
        return call_user_func_array([self::$app, $method], $arguments);
    }

}
