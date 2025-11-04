<?php

use DI\ContainerBuilder;
use DI\Bridge\Slim\Bridge;
use Dotenv\Dotenv;
use Dotenv\Exception\InvalidPathException;

use Dzion\Core\SlimApp\Route;

try {
    Dotenv::createImmutable(ROOT_PATH)->load();
} catch (InvalidPathException $e) {

}

$container = (new ContainerBuilder())->addDefinitions([
    'root_path'   => ROOT_PATH,
    'config_path' => ROOT_PATH . '/config'
])->build();

$app = Bridge::create($container);
$app->addRoutingMiddleware();
$app->addBodyParsingMiddleware();

$container->set('response', function () use ($app) {
    return $app->getResponseFactory()->createResponse();
});

Route::create($app);

require ROOT_PATH . '/routes/web.php';
