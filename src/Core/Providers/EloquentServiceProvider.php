<?php

namespace Dzion\Core\Providers;

use Dzion\Core\Database\Eloquent\EloquentConnection;

class EloquentServiceProvider extends ServiceProvider
{
    public function register() : void
    {
        $config = $this->app->get('db_config');

        $dbConfig = new \Dzion\Core\Database\Dto\DbConfigDto(
            host: $config['host'],
            database:$config['database'],
            username: $config['username'],
            password: $config['password'],
            port: $config['port'],
            driver: $config['driver'],
        );

        $capsule = (new EloquentConnection($dbConfig))->getCapsule();

    }
}
