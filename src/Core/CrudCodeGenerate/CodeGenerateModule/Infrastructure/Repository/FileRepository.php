<?php

namespace Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Infrastructure\Repository;

use Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Domain\Entity\Paths;

class FileRepository
{

    protected string $stubPath;

    public function __construct(
        protected Paths $paths,
        protected string $modelName
    ) {
        $this->stubPath = $paths->stubPath;
    }

    public function generate(string $path, string $stubFile, array $data) : mixed {

        $content = $this->getStub($stubFile);
        $keys = array_keys($data);
        $values = array_values($data);

        foreach ($keys as $key => $value) {
            $keys[$key] = '{{ ' . $value . ' }}';
        }

        $result = str_replace($keys, $values, $content);
        return file_put_contents($path, $result);
    }

    public function createModuleFolders(): mixed
    {
        $modulePaths = $this->paths->paths;

        if(!empty($modulePaths)) {
            $appPath = $this->paths->appPath;
            foreach ($modulePaths as $path) {
                $appPath .= '/' . $path;
                $this->createDirectory($appPath);
            }
        }

        $paths = [
            $this->paths->controller,
            $this->paths->model,
            $this->paths->repository,
            $this->paths->repository,
            $this->paths->request,
            $this->paths->dto,
            $this->paths->vuePages . '/' . $this->modelName,
            $this->paths->vueComposable . '/' . $this->modelName,
        ];

        foreach ($paths as $path) {
            $this->createDirectory($path);
        }

        return true;
    }

    protected function createDirectory(string $path): string
    {
        if (! file_exists($path))
            mkdir($path, 0777, true);
        return $path;
    }

    protected function getStub(string $stubName): string
    {
        $path = $this->stubPath . '/' . $stubName . '.stub';
        if(!file_exists($path)) die('Не найден файл: ' . $path);
        return file_get_contents($path);
    }

    public function fileAddContent(string $path, string $newContent, int $position, string $separate = "\n\t") : mixed
    {
        $content = file_get_contents($path);
        if (strpos($content, $newContent) === false) {
            $saveContent = substr_replace($content, $separate . $newContent, $position, 0);
            return file_put_contents($path, $saveContent);
        }
        return true;
    }

    public function deleteMigration(string $migrationFile) : void {

        $files = glob($migrationFile);

        foreach ($files as $file) {
            $object = include_once $file;
            $object->down();
            unlink($file);
        }

    }
}
