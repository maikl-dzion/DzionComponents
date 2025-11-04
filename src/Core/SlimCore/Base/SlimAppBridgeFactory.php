<?php

namespace Dzion\Core\SlimCore\Base;

use DI\Bridge\Slim\Bridge;
use DI\ContainerBuilder;
use DI\Container;
use Slim\App;

use Dzion\Core\SlimCore\Bootstrap\LoadEnvironmentVariables;
use Dzion\Core\SlimCore\Bootstrap\LoadConfigs;
use Dzion\Core\SlimCore\Bootstrap\Facades\Facade;
use Dzion\Core\SlimCore\Route;

class SlimAppBridgeFactory extends AppKernel
{

    public App $app;

    public Container $container;

    protected array $bootstrappers = [
        LoadEnvironmentVariables::class,
        LoadConfigs::class,
    ];

    public function __construct(
        protected string $rootPath,
        protected string $configDir = 'config'
    )
    {
        $this->init();
    }

    protected function createApp(Container $container): App
    {
        return Bridge::create($container);
    }

    protected function init(): void
    {

        $container = (new ContainerBuilder())->addDefinitions([
            'root_path' => $this->rootPath,
            'config_path' => $this->rootPath . '/' . $this->configDir
        ])->build();

        $this->app = $this->createApp($container);
        $this->app->addRoutingMiddleware();
        $this->app->addBodyParsingMiddleware();
        $this->container = $this->app->getContainer();

        Facade::setFacadeContainer($this->container);
        Route::create($this->app);

        $this->loadBootstrappers();
        $this->loadMiddlewares();
        $this->registerProviders();
        $this->registerFacades();

    }

    protected function loadRoutes(): void
    {
        $app = $this->app;

        require_once $this->container->get('root_path') . '/routes/web.php';

    }

    public function run(): void
    {
        $this->loadRoutes();
        $this->app->run();
    }

    public function app(): App
    {
        return $this->app;
    }
}
