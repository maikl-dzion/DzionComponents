<?php

namespace Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Domain\Entity;

class Paths
{

    // --- Api Paths
    public  array $paths;
    public  string $appPath;
    public  string $modulePath;
    public  string $controller;
    public  string $model;
    public  string $request;
    public  string $repository;
    public  string $database;
    public  string $dto;
    public  string $apiRoute = '';

    // --- Vue Paths
    public  string $vueStore;
    public  string $vueComposable;
    public  string $vuePages;
    public  string $vueRoute;
    public  string $vueMenu;

    public function __construct(
        public string    $apiPath,
        protected string $frontPath,
        public string $stubPath,
    )
    {
    }

    public function create(array $paths) : self
    {
        $this->paths = $paths;
        $path = '/' . implode('/', $this->paths);

        $this->createApiPaths($path);

        $this->createVueSpaPaths();

        return $this;
    }

    protected function createApiPaths(string $path) : void
    {

        // $this->apiRoute = ''; //$this->apiPath . '/routes/crud_routes.php';
        $this->database   = $this->apiPath . '/Database';
        $this->appPath    = $this->apiPath . '/App';
        $this->modulePath = $this->appPath . $path;

        $this->controller = $this->modulePath . '/Controllers';
        $this->request    = $this->modulePath . '/Requests';
        $this->model      = $this->modulePath . '/Models';
        $this->repository = $this->modulePath . '/Repositories';
        $this->dto        = $this->modulePath . '/Dto';

    }

    public function createVueSpaPaths() : void {

        $this->vueStore      = $this->frontPath  . '/store/crud';
        $this->vueComposable = $this->frontPath  . '/composables/crud/use-handlers';
        $this->vuePages      = $this->frontPath  . '/pages';
        $this->vueRoute      = $this->frontPath  . '/router/crud_routes.ts';
        $this->vueMenu       = $this->frontPath  . '/composables/crud/use-base/useCrudMenu.ts';

    }

}
