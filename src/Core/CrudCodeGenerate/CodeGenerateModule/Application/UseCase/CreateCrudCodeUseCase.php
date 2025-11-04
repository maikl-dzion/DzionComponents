<?php

namespace Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Application\UseCase;

use Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Application\Dto\ConfigDto;
use Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Application\Dto\NamespaceDto;
use Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Application\Dto\PathsDto;
use Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Domain\Entity\FieldsParser;
use Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Domain\Entity\ModelData;
use Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Domain\Entity\Paths;
use Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Infrastructure\Repository\FileRepository;

class CreateCrudCodeUseCase
{

    protected string $modelName;
    protected ModelData $model;
    protected FileRepository $repository;
    protected array $replaceData;
    protected PathsDto $pathsDto;
    protected NamespaceDto $namespaceDto;

    public function __construct(
        protected ConfigDto $configDto,
    )
    {

        $this->pathsDto = new PathsDto(
            $this->configDto->apiPath,
            $this->configDto->frontPath,
            $this->configDto->stubPath
        );

        $this->namespaceDto = new NamespaceDto(
            appNamespace: $this->configDto->namespace->app,
            baseNamespace: $this->configDto->namespace->base
        );

    }

    public function create(mixed $data) : array
    {

        $status = true;

        $this->model = (new ModelData(
            name: $data->name,
            pageUrl: $data->page_url,
            image: $data->image,
            path: $data->path,
            labels: (array)$data->labels,
            fieldsParser: new FieldsParser($data->fields),
            paths: new Paths(
                $this->pathsDto->apiPath,
                $this->pathsDto->frontPath,
                $this->pathsDto->stubPath
            ),
            namespaceDto: $this->namespaceDto
        ))->create();

        $this->replaceData = $this->model->getReplaceData();
        $this->modelName = $this->model->getModelName();
        $this->repository = new FileRepository(
            $this->model->paths,
            $this->model->getModelName(),
        );

        $this->createApiCode();

        $this->createVueSpaCode();

        return [
            'status' => $status
        ];
    }

    protected function createApiCode() : void
    {

        $this->repository->createModuleFolders();

        $name = $this->modelName;
        $paths = $this->model->paths;

        $apiModules = [
            'Module/Controller' => [$paths->controller . '/' . $name . 'Controller.php'],
            'Module/Model' => [$paths->model . '/' . $name . '.php'],
            'Module/Request' => [$paths->request . '/' . $name . 'Request.php'],
            'Module/Repository' => [$paths->repository . '/' . $name . 'Repository.php'],
            'Module/Factory' => [$paths->database . '/factories/' . $name . 'Factory.php'],
            'Module/Seeder' => [$paths->database . '/seeders/' . $name . 'Seeder.php'],
            'Module/Dto'    => [$paths->dto . '/' . $name . 'Dto.php'],
        ];

        foreach ($apiModules as $stub => $item) {
            $filePath = $item[0];
            $this->repository->generate($filePath, $stub, $this->replaceData);
        }

        $this->createMigration();

        if($this->configDto->apiRoute && file_exists($this->configDto->apiRoute)) {
            $this->createApiRoute($this->configDto->apiRoute);
        }

    }

    protected function createVueSpaCode() : void
    {

        $name = $this->modelName;
        $paths = $this->model->paths;
        $ext = 'ts';

        $apiModules = [
            'Module/Vue/Store' => [$paths->vueStore . '/' . $name . '.' . $ext],
            'Module/Vue/Model' => [$paths->vueComposable . '/' . $name . '/useModel.' . $ext],
            'Module/Vue/Composable' => [$paths->vueComposable . '/' . $name . '/useHandler.' . $ext],

            'Module/Vue/Index'  => [$paths->vuePages  . '/' . $name . '/Index.vue'],
            'Module/Vue/List'   => [$paths->vuePages  . '/' . $name . '/List.vue'],
            'Module/Vue/Create' => [$paths->vuePages . '/' . $name . '/Create.vue'],
            'Module/Vue/Edit'   => [$paths->vuePages   . '/' . $name . '/Edit.vue'],
            'Module/Vue/Show'   => [$paths->vuePages   . '/' . $name . '/Show.vue'],
            'Module/Vue/Test'   => [$paths->vuePages   . '/' . $name . '/Test.vue'],
        ];

        foreach ($apiModules as $stub => $item) {
            $filePath = $item[0];
            $this->repository->generate($filePath, $stub, $this->replaceData);
        }

        $this->createVueSpaMenuAndRoute();

    }

    protected function createMigration() : mixed
    {
        $paths = $this->model->paths;
        $tableName = $this->model->getTableName();
        $name = '_create_' . $tableName . '_table';
        $path = $paths->database . '/migrations';
        $this->repository->deleteMigration($path . '/*'. $name .'.php');
        $path = $path . '/' . date('Y_m_d_His') . $name . '.php';
        return $this->repository->generate($path, 'Module/Migration', $this->replaceData);
    }

    protected function createApiRoute(string $apiRoutePath) : mixed
    {

        $path  =  $apiRoutePath;
        $name  =  $this->modelName;
        $kebabName = $this->replaceData['KEBAB_NAME'];
        $namespace = $this->replaceData['NAMESPACE'];
        $newContent = "Route::resource('{$kebabName}', \\{$namespace}{$name}\\Controllers\\{$name}Controller::class);";

        $content = file_get_contents($path);
        if (strpos($content, $newContent) === false) {
            $saveContent = $content . "\n" . $newContent ;
            return file_put_contents($path, $saveContent);
        }

        return false;
    }

    protected function createVueSpaMenuAndRoute() : mixed
    {

        $modelName = $this->replaceData['MODEL_NAME'];
        $kebabName = $this->replaceData['KEBAB_NAME'];
        $title     = $this->model->getLabels('table');
        $paths = $this->model->paths;
        $position = 16; // Позиция для вставки

        $path = $paths->vueMenu;
        $newContent = "{ path: '/{$kebabName}/index', name: '{$kebabName}-index', title: '{$title}', icon: ''},";
        $this->repository->fileAddContent($path, $newContent, $position);

        $path = $paths->vueRoute;
        $newContent = "{ path: '/{$kebabName}/:page/:id?', component: () => import('@/pages/{$modelName}/Index.vue'),  name: '{$kebabName}-index', props: true },";
        $this->repository->fileAddContent($path, $newContent, $position);

        return [];
    }

}
