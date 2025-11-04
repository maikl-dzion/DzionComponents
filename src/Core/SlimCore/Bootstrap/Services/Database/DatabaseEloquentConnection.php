<?php

namespace Dzion\Core\SlimCore\Bootstrap\Services\Database;

use Illuminate\Database\Capsule\Manager as Capsule;

class DatabaseEloquentConnection
{

    public function handle(array $data) : mixed {

        $capsule = new Capsule;
        $capsule->addConnection($data);
        $capsule->setAsGlobal();
        $capsule->bootEloquent();

        return $capsule;
    }

}
