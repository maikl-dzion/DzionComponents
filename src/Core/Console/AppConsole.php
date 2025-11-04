<?php

namespace Dzion\Core\Console;

use Dzion\Core\Config\ConfigInterface;
use Symfony\Component\Console\Application;

class AppConsole
{

    protected Application $application;

    public function __construct(
        protected ConfigInterface $config,
    )
    {

        $this->init();

    }

    protected function init(): void
    {
        $this->application = new Application();

        $this->registerCommands();

    }

    protected function registerCommands() : void
    {
        $commands = $this->config->get('app/commands');

        foreach ($commands as $command => $args) {
            $object = (!empty($args)) ? new $command($args) : new $command();
            $this->application->add($object);
        }
    }

    public function run(): void
    {
        $this->application->run();
    }

}
