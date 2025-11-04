<?php

namespace Dzion\Core\SlimCore\Bootstrap\Providers;

abstract  class ServiceProvider
{

    public function __construct(
        protected mixed $container
    )
    {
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
