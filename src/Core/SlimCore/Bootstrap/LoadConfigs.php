<?php

namespace Dzion\Core\SlimCore\Bootstrap;

use DI\Container;

class LoadConfigs {

    public function bootstrap(Container $app) : void {

        $configPath =  $app->get('config_path');

        $configs = [];

        if(file_exists($configPath)) {
            $files = glob($configPath . "/*.php");

            foreach($files as $filePath) {
                $fileName = basename($filePath, ".php");
                $configs[$fileName] = require_once $filePath;
            }
        }

        $app->set('config', $configs);

    }

}
