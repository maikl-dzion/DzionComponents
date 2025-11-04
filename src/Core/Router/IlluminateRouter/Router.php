<?php

namespace Dzion\Core\Router\IlluminateRouter;

use Dzion\Core\Request\RequestInterface;
use Dzion\Core\Response\ResponseInterface;
use Dzion\Core\Router\RouterInterface;
use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Http\Request;
use Illuminate\Routing\Router as IlluminateRouter;

class Router implements RouterInterface
{
    protected IlluminateRouter $router;
    protected Request $request;

    public function __construct(protected Container $app)
    {
        $this->request = Request::capture();
        $this->app->instance('Illuminate\Http\Request', $this->request);
        $events = new Dispatcher($this->app);
        $this->router = new IlluminateRouter($events, $this->app);

        $this->app->bind(
            RequestInterface::class,
            \Dzion\Core\Request\SymfonyRequest\Request::class,
        );

        $this->app->bind(
            ResponseInterface::class,
            \Dzion\Core\Response\SymfonyResponse\Response::class
        );

    }

    public function getRouter() : mixed
    {
        return $this->router;
    }

    public function route() : IlluminateRouter
    {
        return $this->router;
    }

    public function run() : ResponseInterface
    {
        return $this->router->dispatch($this->request);
    }
}
