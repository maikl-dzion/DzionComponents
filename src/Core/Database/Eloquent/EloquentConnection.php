<?php

namespace Dzion\Core\Database\Eloquent;

use Dzion\Core\Database\Dto\DbConfigDto;
use Illuminate\Container\Container;
use Illuminate\Database\Capsule\Manager;
use Illuminate\Events\Dispatcher;

class EloquentConnection
{
    protected Manager $capsule;

    public function __construct(
        protected DbConfigDto $config
    )
    {
        $this->connect();
    }

    public function getCapsule() : Manager {
        return $this->capsule;
    }

    protected function connect(): void
    {

        $capsule = new Manager();

        $capsule->addConnection([
            'driver'    => $this->config->driver,
            'host'      => $this->config->host,
            'database'  => $this->config->database,
            'username'  => $this->config->username,
            'password'  => $this->config->password,
            'charset'   => $this->config->charset,
            'port'      => $this->config->port,
            'collation' => 'utf8_unicode_ci',
            'prefix'    => '',
        ]);

        $capsule->setAsGlobal();
        $capsule->setEventDispatcher(new Dispatcher(new Container()));
        $capsule->bootEloquent();
        $capsule->connection()->listen(function ($query) {
            // echo "\n";
            //var_dump($query->sql);
        });

        $this->capsule = $capsule;

    }
}
