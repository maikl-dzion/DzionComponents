<?php

namespace Dzion\Core\SlimCore\Bootstrap\Providers;

use Dzion\Core\SlimCore\Bootstrap\Services\Database\DatabaseEloquentConnection;

class DatabaseServiceProvider extends ServiceProvider
{

    public function register() : void
    {

        if(!empty($config = $this->getDbConfig())) {

            $capsule = (new DatabaseEloquentConnection())->handle($config);

            $this->container->set('database', $capsule);
        }

    }

    protected function getDbConfig() : array {

        $config = $this->container->get('config');

        if(!empty($config['database'])) {
            $dbConfig = $config['database'];
            $default  = $dbConfig['default'] ?? 'mysql';
            return $dbConfig['connections'][$default] ?? [];
        }

        return [];
    }


}
