<?php

namespace App\Facades;

use App\Core\Facade;

class Database extends Facade
{

    protected static function getFacadeAccessor()
    {
        return 'database';
    }

}
