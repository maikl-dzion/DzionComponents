<?php

namespace Dzion\Core\SlimCore\Base;

class AppKernel
{

    protected array $middlewares = [];

    protected array $providers = [];

    protected array $facades = [];

    protected function loadBootstrappers(): void
    {
        foreach ($this->bootstrappers as $bootstrap) {
            (new $bootstrap())->bootstrap($this->container);
        }
    }

    protected function loadMiddlewares(): void
    {

        $this->fromСonfigToArray('middlewares');

        foreach ($this->middlewares as $middleware) {
            $this->app->add(new $middleware($this->container));
        }
    }

    protected function registerProviders() : void
    {

        $this->fromСonfigToArray('providers');

        foreach ($this->providers as $provider) {
            (new $provider($this->container))->register();
        }
    }

    protected function registerFacades() : void
    {

        $this->fromСonfigToArray('facades');

        foreach ($this->facades as $alias => $facade) {
            class_alias($facade, $alias);
        }
    }

    protected function fromСonfigToArray(string $name) : array {

        $config = $this->container->get('config');
        if(!empty($config['app'][$name])) {
            $this->$name = array_merge($this->$name, $config['app'][$name]);
        }

        return $this->$name;
    }

}
