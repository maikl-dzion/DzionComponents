
```````````

#!/usr/bin/env php
<?php

define('ROOT_PATH', dirname(__DIR__));
define('REMOTE_LIB_ROOT', 'C:/Users/dzion/Desktop/PHP-SIMPLE-API/Dzion');

require_once REMOTE_LIB_ROOT . '/vendor/autoload.php';
require_once ROOT_PATH . '/vendor/autoload.php';

use Dzion\Core\Leaf\Database\Database;
use Dzion\Core\Leaf\Console\Utils\Command;
use Dzion\Core\Leaf\Console\Command\GreetCommand;

$db = new Database(
    host: 'localhost',
    dbname: 'slim_mini',
    user: 'root',
    password: '1234',
    dbtype: 'mysql',
);

$app = (new \Dzion\Core\Leaf\Console\Console())->createApp([
    'name' => 'My CLI App',
    'version' => '1.0.0'
]);

$app->command('greet', function (Command $command) {
    $command->write('Hello, world!');
});

$app->register(GreetCommand::class);

$app->run();


// php index.php greet maikl запуск команды
