<?php

namespace Dzion\Core\Leaf\Router;

use Leaf\Http\Request;
use Leaf\Anchor;
use Leaf\Config;
use Leaf\Exception\General;

abstract class BaseRouter
{

    protected static array $config = [
        'mode' => 'development',
        'debug' => true,
        'app.down' => false,
    ];

    protected static array $hooks = [
        'router.before' => false,
        'router.before.route' => false,
        'router.before.dispatch' => false,
        'router.after.dispatch' => false,
        'router.after.route' => false,
        'router.after' => false,
    ];

    protected static $downHandler;
    protected static array $routeSpecificMiddleware = [];
    protected static $notFoundHandler;
    protected static array $middleware = [];
    protected static array $namedMiddleware = [];
    protected static array $routes = [];
    protected static array $appRoutes = [];
    protected static array $namedRoutes = [];
    protected static array $routeMiddleware = [];
    protected static mixed $groupRoute = '';
    protected static string $namespace = '';
    protected static string $requestedMethod = '';
    protected static string $serverBasePath = '';

    public static function dispatch(callable | null $callback = null) : mixed
    {
        $config = static::$config;

        if (class_exists('Leaf\App')) {
            $config = array_merge($config, [
                'mode' => Config::get('mode') ?? 'development',
                'app.down' => Anchor::toBool(Config::get('app.down')) ?? false,
                'debug' => Anchor::toBool(Config::get('debug')) ?? false,
            ]);
        }

        if ($config['app.down'] === true) {
            if (!static::$downHandler) {
                if (class_exists('Leaf\App')) {
                    static::$downHandler = function () {
                        General::defaultDown();
                    };
                } else {
                    static::$downHandler = function () {
                        echo 'App is down for maintenance';
                    };
                }
            }

            return static::invoke(static::$downHandler);
        }

        $middleware = static::$middleware;

        if (is_callable($callback)) {
            static::hook('router.after', $callback);
        }

        static::callHook('router.before');

        if (count($middleware) > 0) {
            if (is_string($middleware[0])) {
                (new $middleware[0])->call();
            } else {
                $middleware[0]->call();
            }
        }

        static::callHook('router.before.route');

        static::$requestedMethod = Request::getMethod();

        if (isset(static::$routeSpecificMiddleware[static::$requestedMethod])) {
            static::handle(static::$routeSpecificMiddleware[static::$requestedMethod]);
        }

        static::callHook('router.before.dispatch');

        $numHandled = 0;
        $response = [];

        if (isset(static::$routes[static::$requestedMethod])) {
            $response = static::make(
                null,
                true
            );
        }

        static::callHook('router.after.dispatch');

        if (empty($response)) {
            if (!static::$notFoundHandler) {
                if (class_exists('Leaf\App')) {
                    static::$notFoundHandler = function () {
                        General::default404();
                    };
                } else {
                    static::$notFoundHandler = function () {
                        echo 'Route not found';
                    };
                }
            }

            static::invoke(static::$notFoundHandler);
        }

        // if it originally was a HEAD request, clean up after ourselves by emptying the output buffer
        if ($_SERVER['REQUEST_METHOD'] == 'HEAD') {
            ob_end_clean();
        }

        static::callHook('router.after.route');

        restore_error_handler();

        static::callHook('router.after');

        return $response;
    }

    private static function make(array | null $routes = null, bool $quitAfterRun = false, string | null $uri = null): mixed
    {
        $routeToHandle = static::findRoute($routes, $uri, $quitAfterRun);
        if (!empty($routeToHandle)) {
            if (count($routeToHandle) > 1) {
                foreach ($routeToHandle as $route) {
                    $response[] = static::resolve($route['handler'], $route['params']);
                }
            } else {
                $handler = $routeToHandle[0]['handler'];
                $params  = $routeToHandle[0]['params'];
                $response = static::resolve($handler, $params);
            }
        }

        return $response;
    }

    private static function resolve(mixed $handler, array $params = []) : mixed
    {
        if (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }

        $response = null;

        if (stripos($handler, '@') !== false) {
            list($controller, $method) = explode('@', $handler);

            if (!class_exists($controller)) {
                trigger_error("$controller not found. Cross-check the namespace if you're sure the file exists");
            }

            if (!method_exists($controller, $method)) {
                trigger_error("$method method not found in $controller");
            }

            $response = call_user_func_array([new $controller(), $method], $params);

            if ($response === false) {
                $response = forward_static_call_array([$controller, $method], $params);
            }
        }

        return $response;
    }

    public static function run(callable | null $callback = null) : mixed
    {
        $config = static::$config;

        if (class_exists('Leaf\App')) {
            $config = array_merge($config, [
                'mode' => Config::get('mode') ?? 'development',
                'app.down' => Anchor::toBool(Config::get('app.down')) ?? false,
                'debug' => Anchor::toBool(Config::get('debug')) ?? false,
            ]);
        }

        if ($config['app.down'] === true) {
            if (!static::$downHandler) {
                if (class_exists('Leaf\App')) {
                    static::$downHandler = function () {
                        General::defaultDown();
                    };
                } else {
                    static::$downHandler = function () {
                        echo 'App is down for maintenance';
                    };
                }
            }

            return static::invoke(static::$downHandler);
        }

        $middleware = static::$middleware;

        if (is_callable($callback)) {
            static::hook('router.after', $callback);
        }

        static::callHook('router.before');

        if (count($middleware) > 0) {
            if (is_string($middleware[0])) {
                (new $middleware[0])->call();
            } else {
                $middleware[0]->call();
            }
        }

        static::callHook('router.before.route');

        static::$requestedMethod = Request::getMethod();

        if (isset(static::$routeSpecificMiddleware[static::$requestedMethod])) {
            static::handle(static::$routeSpecificMiddleware[static::$requestedMethod]);
        }

        static::callHook('router.before.dispatch');

        $numHandled = 0;

        if (isset(static::$routes[static::$requestedMethod])) {
            $numHandled = static::handle(
                null,
                true
            );
        }

        static::callHook('router.after.dispatch');

        if ($numHandled === 0) {
            if (!static::$notFoundHandler) {
                if (class_exists('Leaf\App')) {
                    static::$notFoundHandler = function () {
                        General::default404();
                    };
                } else {
                    static::$notFoundHandler = function () {
                        echo 'Route not found';
                    };
                }
            }

            static::invoke(static::$notFoundHandler);
        }

        // if it originally was a HEAD request, clean up after ourselves by emptying the output buffer
        if ($_SERVER['REQUEST_METHOD'] == 'HEAD') {
            ob_end_clean();
        }

        static::callHook('router.after.route');

        restore_error_handler();

        return static::callHook('router.after') ?? ($numHandled !== 0);
    }

    public static function handleUrl(string $method, string $url) : void
    {
        if (isset(static::$routes[$method])) {
            static::handle(
                static::$routes[$method],
                true,
                $url
            );
        }
    }

    protected static function mapHandler(mixed $handler, mixed $options): array
    {
        if (is_array($handler)) {
            $handlerData = $handler;

            if (is_string($handler['middleware'] ?? null)) {
                $handlerData['middleware'] = static::$namedMiddleware[$handler['middleware']] ?? null;
            }

            if (isset($handler['handler'])) {
                $handler = $handler['handler'];
                unset($handlerData['handler']);
            } else {
                foreach ($handler as $key => $value) {
                    if (
                        (is_numeric($key) && is_callable($value))
                        || is_numeric($key) && is_string($value) && strpos($value, '@')
                    ) {
                        $handler = $handler[$key];
                        unset($handlerData[$key]);
                        break;
                    }
                }
            }

            foreach ($handlerData as $key => $value) {
                if (isset($value)) {
                    $options[$key] = $value;
                }
            }
        }

        return [$handler, $options];
    }

    public static function hook(string $name, callable $handler) : void
    {
        if (!isset(static::$hooks[$name])) {
            trigger_error("$name is not a valid hook! Refer to the docs for all supported hooks");
        }

        static::$hooks[$name] = $handler;
    }

    private static function callHook(string $name) : mixed
    {
        return is_callable(static::$hooks[$name]) ? static::$hooks[$name]() : null;
    }

    public static function before(string $methods, string $path, callable $handler) : void
    {
        if (is_array($path)) {
            if (!isset(static::$namedRoutes[$path[0]])) {
                trigger_error('Route named ' . $path[0] . ' not found');
            }

            $path = static::$namedRoutes[$path[0]];
        }

        $path = static::$groupRoute . '/' . trim($path, '/');
        $path = static::$groupRoute ? rtrim($path, '/') : $path;

        foreach (explode('|', $methods) as $method) {
            static::$routeSpecificMiddleware[$method][] = [
                'pattern' => $path,
                'handler' => $handler,
            ];
        }
    }

    public static function use(mixed $newMiddleware) : void
    {
        if (in_array($newMiddleware, static::$middleware)) {
            $middleware_class = get_class($newMiddleware);
            throw new \RuntimeException("Circular Middleware setup detected. Tried to queue the same Middleware instance ({$middleware_class}) twice.");
        }

        if (!empty(static::$middleware)) {
            $newMiddleware->setNextMiddleware(static::$middleware[0]);
        }

        array_unshift(static::$middleware, $newMiddleware);
    }

    public static function getRoute(): array
    {
        $route = [];
        $currentRoute = static::findRoute();

        if (isset($currentRoute[0])) {
            $route = array_merge($route, [
                'pattern' => $currentRoute[0]['route']['pattern'],
                'path' => static::getCurrentUri(),
                'method' => Request::getMethod(),
                'name' => $currentRoute[0]['route']['name'] ?? null,
                'handler' => $currentRoute[0]['route']['handler'],
                'params' => $currentRoute[0]['params'] ?? [],
            ]);
        }

        return array_merge($route);
    }

    private static function findRoute(
        array | null $routes = null,
        string | null $uri = null,
        bool $returnFirst = true
    ) : array {
        $handledRoutes = [];
        $uri = $uri ?? static::getCurrentUri();
        $routes = $routes ?? static::$routes[static::$requestedMethod];

        foreach ($routes as $route) {
            // Replace all curly braces matches {} into word patterns (like Laravel)
            $route['pattern'] = preg_replace('/\/{(.*?)}/', '/(.*?)', $route['pattern']);

            // we have a match!
            if (preg_match_all('#^' . $route['pattern'] . '$#', $uri, $matches, PREG_OFFSET_CAPTURE)) {
                // Rework matches to only contain the matches, not the orig string
                $matches = array_slice($matches, 1);

                // Extract the matched URL parameters (and only the parameters)
                $params = array_map(function ($match, $index) use ($matches) {
                    // We have a following parameter: take the substring from the current param position until the next one's position (thank you PREG_OFFSET_CAPTURE)
                    if (isset($matches[$index + 1]) && isset($matches[$index + 1][0]) && $matches[$index + 1][0][1] != -1 && is_array($matches[$index + 1][0])) {
                        return trim(substr($match[0][0], 0, $matches[$index + 1][0][1] - $match[0][1]), '/');
                    }

                    // We have no following parameters: return the whole lot
                    return isset($match[0][0]) ? trim($match[0][0], '/') : null;
                }, $matches, array_keys($matches));

                $routeData = [
                    'params' => $params,
                    'handler' => $route['handler'],
                    'route' => $route,
                ];

                $handledRoutes[] = $routeData;

                if ($returnFirst) {
                    break;
                }
            }
        }

        return $handledRoutes;
    }

    private static function handle(array | null $routes = null, bool $quitAfterRun = false, string | null $uri = null): int
    {
        $routeToHandle = static::findRoute($routes, $uri, $quitAfterRun);
        if (!empty($routeToHandle)) {
            if (count($routeToHandle) > 1) {
                foreach ($routeToHandle as $route) {
                    static::invoke($route['handler'], $route['params']);
                }
            } else {
                static::invoke($routeToHandle[0]['handler'], $routeToHandle[0]['params']);
            }
        }

        return count($routeToHandle);
    }

    private static function invoke(mixed $handler, array $params = []) : void
    {
        if (is_callable($handler)) {
            call_user_func_array(
                $handler,
                $params
            );
        } elseif (stripos($handler, '@') !== false) {
            list($controller, $method) = explode('@', $handler);

            if (!class_exists($controller)) {
                trigger_error("$controller not found. Cross-check the namespace if you're sure the file exists");
            }

            if (!method_exists($controller, $method)) {
                trigger_error("$method method not found in $controller");
            }

            // First check if is a static method, directly trying to invoke it.
            // If isn't a valid static method, we will try as a normal method invocation.
            if (call_user_func_array([new $controller(), $method], $params) === false) {
                // Try to call the method as a non-static method. (the if does nothing, only avoids the notice)
                if (forward_static_call_array([$controller, $method], $params) === false);
            }
        }
    }

    public function registerMiddleware(string $name, callable $middleware) {
        static::$namedMiddleware[$name] = $middleware;
    }

    public static function getBasePath(): string {
        if (static::$serverBasePath === '') {
            static::$serverBasePath = implode('/', array_slice(explode('/', $_SERVER['SCRIPT_NAME']), 0, -1)) . '/';
        }
        return static::$serverBasePath;
    }

    public static function setBasePath(string $serverBasePath) : void {
        static::$serverBasePath = $serverBasePath;
    }

    public static function getCurrentUri(): string
    {
        // Get the current Request URI and remove rewrite base path from it (= allows one to run the router in a sub folder)
        $uri = substr(rawurldecode($_SERVER['REQUEST_URI']), strlen(static::getBasePath()));

        if (strstr($uri, '?')) {
            $uri = substr($uri, 0, strpos($uri, '?'));
        }

        return '/' . trim($uri, '/');
    }

    public static function configure(array $config) : void {
        static::$config = array_merge(static::$config, $config);
    }

    public static function routes(): array {
        return static::$appRoutes;
    }

    public static function setNamespace(string $namespace) {
        static::$namespace = $namespace;
    }

    public static function getNamespace(): string {
        return static::$namespace;
    }
}
