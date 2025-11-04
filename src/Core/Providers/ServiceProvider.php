<?php

namespace Dzion\Core\Providers;

use Dzion\Core\Interfaces\ServiceProviderInterface;

abstract class ServiceProvider implements ServiceProviderInterface
{

    public function __construct(mixed $app)
    {
        $this->app = $app;
    }

    public function register() : void
    {
        //
    }

    public function boot() : void
    {
        //
    }

}
