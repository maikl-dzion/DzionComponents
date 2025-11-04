<?php

use Dzion\Core\Database\Eloquent\EloquentConnection;

define('ROOT_PATH', dirname(__DIR__));
define('REMOTE_LIB_ROOT', 'C:/Users/dzion/Desktop/PHP-SIMPLE-API/Dzion');

require_once REMOTE_LIB_ROOT . '/vendor/autoload.php';

$dbConfig = new \Dzion\Core\Database\Dto\DbConfigDto(
    host: 'localhost',
    database: 'slim_mini',
    username: 'root',
    password: '1234',
    port: 3306,
    driver: 'mysql',
);

$capsule = (new EloquentConnection($dbConfig))->getCapsule();

require_once REMOTE_LIB_ROOT . '/database/default/migration.php';

$migration = new EloquentMigration();

// $migration->down();

$migration->up();
