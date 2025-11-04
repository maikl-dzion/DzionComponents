<?php

namespace Dzion\Core\Router\PhpRouter;

use Dzion\Core\Container\IlluminateContainer\ContainerInterface;
use Dzion\Core\Request\RequestInterface;
use Dzion\Core\Request\SymfonyRequest\Request;
use Dzion\Core\Response\ResponseInterface;
use Dzion\Core\Response\SymfonyResponse\Response;
use Dzion\Core\Router\RouterInterface;
use MiladRahimi\PhpRouter\Router As PhpRouter;

class Router implements RouterInterface
{
    protected PhpRouter $router;

    public function __construct(protected mixed $app)
    {

        $this->router = PhpRouter::create();
        $this->router->setPublisher(new Publisher());

        $this->router->getContainer()->singleton(
            RequestInterface::class,
            Request::class,
        );

        $this->router->getContainer()->singleton(
            ResponseInterface::class,
            Response::class
        );

        $this->router->getContainer()->singleton(
            ContainerInterface::class,
            $this->app
        );

    }

    public function getRouter() : mixed
    {
        return $this->router;
    }

    public function route() : PhpRouter
    {
        return $this->router;
    }

    public  function run() : Publisher
    {

        $this->router->dispatch();

        return $this->router->getPublisher();
    }

}
