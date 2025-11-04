<?php

namespace Dzion\Core\SlimCore\Bootstrap;

use Dotenv\Exception\InvalidPathException;
use Dotenv\Exception\InvalidFileException;
use Dotenv\Dotenv;
use DI\Container;

class LoadEnvironmentVariables
{

    public function bootstrap(Container $app)
    {

        try {

            $envPath = $app->get('root_path');

            Dotenv::createImmutable($envPath)->load();

        } catch (InvalidPathException $e) {
            exit('The environment path is invalid: ' . $e->getMessage());
        } catch (InvalidFileException $e) {
            exit('The environment file is invalid: ' . $e->getMessage());
        }
    }

}
