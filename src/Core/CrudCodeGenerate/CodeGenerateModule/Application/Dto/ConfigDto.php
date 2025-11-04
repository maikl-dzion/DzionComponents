<?php

namespace Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Application\Dto;

class ConfigDto
{

    public string $apiPath;
    public string $frontPath;
    public string $stubPath;
    public string $apiRoute;
    public \stdClass $namespace;

    public function __construct(
        protected string $configPath,
        protected string $rootPath
    )
    {

        if(!file_exists($this->configPath)) {
            die('Не найден файл конфигурации!');
        }

        $this->init();

    }

    protected function init() {

        $config = parse_ini_file($this->configPath, true);

        $this->frontPath = $config['FRONT']['path'];
        $this->apiPath   = $config['API']['path'];
        $this->stubPath  = $config['API']['stub'];
        $this->apiRoute  = $config['API']['route'];

        $this->namespace = new \stdClass;
        $this->namespace->app  = $config['NAMESPACE']['app'];
        $this->namespace->base = $config['NAMESPACE']['base'];
    }

}
