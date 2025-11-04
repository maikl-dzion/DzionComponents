<?php

namespace Dzion\Core\Leaf\Router;

use Leaf\Exception\General;

class Router extends BaseRouter
{

    public static function set404(object|callable $handler = null) : void
    {
        if (is_callable($handler)) static::$notFoundHandler = $handler;
        else static::$notFoundHandler = function () {
            General::default404();
        };
    }

    public static function setDown(callable | null $handler = null)
    {
        static::$downHandler = $handler;
    }

    public static function mount(string $path, callable|array $handler) : void
    {
        $groupOptions = ['namespace' => null];

        list($handler, $groupOptions) = static::mapHandler(
            $handler,
            $groupOptions
        );

        $namespace = static::$namespace;
        $initialGroupRoute = static::$groupRoute;
        $initialGroupMiddleware = static::$routeMiddleware;

        if ($groupOptions['namespace']) {
            static::$namespace = $groupOptions['namespace'];
        }

        static::$groupRoute = static::$groupRoute . ($path === '/' ? '' : (strpos($path, '/') !== 0 ? "/$path"  : $path));

        if (isset($groupOptions['middleware'])) {
            static::$routeMiddleware = $groupOptions['middleware'];
        }

        call_user_func($handler);

        static::$routeMiddleware = $initialGroupMiddleware;
        static::$namespace = $namespace;
        static::$groupRoute = $initialGroupRoute;
    }

    public static function group(string $path, callable|array $handler) : void
    {
        static::mount($path, $handler);
    }

    public static function match(string $methods, string $pattern, string|array|callable $handler) : void
    {
        $rawPattern = $pattern;
        $pattern = static::$groupRoute . '/' . trim($pattern, '/');
        $pattern = static::$groupRoute ? rtrim($pattern, '/') : $pattern;

        $routeOptions = [
            'name' => null,
            'middleware' => null,
            'namespace' => null,
        ];

        list($handler, $routeOptions) = static::mapHandler(
            $handler,
            $routeOptions
        );

        if (is_string($handler)) {
            $namespace = static::$namespace;

            if ($routeOptions['namespace']) {
                static::$namespace = $routeOptions['namespace'];
            }

            $handler = str_replace('\\\\', '\\', static::$namespace . "\\$handler");

            static::$namespace = $namespace;
        }

        foreach (explode('|', $methods) as $method) {
            static::$routes[$method][] = [
                'pattern' => $pattern,
                'handler' => $handler,
                'name' => $routeOptions['name'] ?? ''
            ];
        }

        static::$appRoutes[] = [
            'methods' => explode('|', $methods),
            'pattern' => $pattern,
            'handler' => $handler,
            'name' => $routeOptions['name'] ?? ''
        ];

        if ($routeOptions['name']) {
            static::$namedRoutes[$routeOptions['name']] = $pattern;
        }

        if ($routeOptions['middleware'] || !empty(static::$routeMiddleware)) {
            static::before($methods, $rawPattern, $routeOptions['middleware'] ?? static::$routeMiddleware);
        }
    }

    public static function all(string $pattern, string|array|callable $handler) : void
    {
        static::match(
            'GET|POST|PUT|DELETE|OPTIONS|PATCH|HEAD',
            $pattern,
            $handler
        );
    }

    public static function get(string $pattern, string|array|callable $handler) : void
    {
        static::match('GET', $pattern, $handler);
    }

    public static function post(string $pattern, string|array|callable $handler) : void
    {
        static::match('POST', $pattern, $handler);
    }

    public static function put(string $pattern, string|array|callable $handler) : void
    {
        static::match('PUT', $pattern, $handler);
    }

    public static function patch(string $pattern, string|array|callable $handler) : void
    {
        static::match('PATCH', $pattern, $handler);
    }

    public static function options(string $pattern, string|array|callable $handler) : void
    {
        static::match('OPTIONS', $pattern, $handler);
    }

    public static function delete(string $pattern, string|array|callable $handler) : void
    {
        static::match('DELETE', $pattern, $handler);
    }

    public static function head(string $pattern, string|array|callable $handler) : void
    {
        static::match('HEAD', $pattern, $handler);
    }

    public static function redirect(
        string $from,
        string $to,
        int $status = 302
    ) {
        static::get($from, function () use ($to, $status) {
            return header("location: $to", true, $status);
        });
    }

    /**
     * Create a resource route for using controllers.
     *
     * This creates a routes that implement CRUD functionality in a controller
     * `/posts` creates:
     * - `/posts` - GET | HEAD - Controller@index
     * - `/posts` - POST - Controller@store
     * - `/posts/{id}` - GET | HEAD - Controller@show
     * - `/posts/create` - GET | HEAD - Controller@create
     * - `/posts/{id}/edit` - GET | HEAD - Controller@edit
     * - `/posts/{id}/edit` - POST | PUT | PATCH - Controller@update
     * - `/posts/{id}/delete` - POST | DELETE - Controller@destroy
     *
     * @param string $pattern The base route to use eg: /post
     * @param string $controller to handle route eg: PostController
     */
    public static function resource(string $pattern, string $controller) : void
    {
        static::match('GET|HEAD', $pattern, "$controller@index");
        static::post($pattern, "$controller@store");
        static::match('GET|HEAD', "$pattern/create", "$controller@create");
        static::match('POST|DELETE', "$pattern/{id}/delete", "$controller@destroy");
        static::match('POST|PUT|PATCH', "$pattern/{id}/edit", "$controller@update");
        static::match('GET|HEAD', "$pattern/{id}/edit", "$controller@edit");
        static::match('GET|HEAD', "$pattern/{id}", "$controller@show");
    }

    /**
     * Create a resource route for using controllers without the create and edit actions.
     *
     * This creates a routes that implement CRUD functionality in a controller
     * `/posts` creates:
     * - `/posts` - GET | HEAD - Controller@index
     * - `/posts` - POST - Controller@store
     * - `/posts/{id}` - GET | HEAD - Controller@show
     * - `/posts/{id}/edit` - POST | PUT | PATCH - Controller@update
     * - `/posts/{id}/delete` - POST | DELETE - Controller@destroy
     *
     * @param string $pattern The base route to use eg: /post
     * @param string $controller to handle route eg: PostController
     */
    public static function apiResource(string $pattern, string $controller) : void
    {
        static::match('GET|HEAD', $pattern, "$controller@index");
        static::post($pattern, "$controller@store");
        static::match('POST|DELETE', "$pattern/{id}/delete", "$controller@destroy");
        static::match('POST|PUT|PATCH', "$pattern/{id}/edit", "$controller@update");
        static::match('GET|HEAD', "$pattern/{id}", "$controller@show");
    }

    public static function push(string|array $route, array | null  $data = null)
    {
        if (is_array($route)) {
            if (!isset(static::$namedRoutes[$route[0]])) {
                trigger_error('Route named ' . $route[0] . ' not found');
            }

            $route = static::$namedRoutes[$route[0]];
        }

        if ($data) {
            $args = '?';

            foreach ($data as $key => $value) {
                $args .= "$key=$value&";
            }

            $data = rtrim($args, '&');
        }

        return header("location: $route$data");
    }

    public static function route(string $routeName, array|string|null $params = null): string
    {
        if (!isset(static::$namedRoutes[$routeName])) {
            trigger_error('Route named ' . $routeName . ' not found');
        }

        $routePath = static::$namedRoutes[$routeName];
        if ($params) {
            if (is_array($params)) {
                foreach ($params as $key => $value) {
                    if (!preg_match('/{('. $key .')}/', $routePath)) {
                        trigger_error('Param "' . $key . '" not found in route "' . static::$namedRoutes[$routeName] . '"');
                    }
                    $routePath = str_replace('{' . $key . '}', $value, $routePath);
                }
            }
            if (is_string($params)) {
                $routePath = preg_replace('/{(.*?)}/', $params, $routePath);
            }
        }

        return $routePath;
    }
}
