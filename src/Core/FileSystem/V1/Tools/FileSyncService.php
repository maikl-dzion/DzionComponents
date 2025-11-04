<?php

namespace Dzion\Core\FileSystem\V1\Tools;

use Closure;
use DirectoryIterator;
use InvalidArgumentException;
use SplFileInfo;

class FileSyncService
{

    public function __construct(
        protected string $sourcePath,
        protected string $targetPath
    )
    {}

    protected function init() {

        if (!is_dir($this->sourcePath) || !is_dir($this->targetPath)) {
            throw new InvalidArgumentException('Исходный и целевой каталоги должны быть допустимыми.');
        }

        $this->sourcePath = rtrim($this->sourcePath, DIRECTORY_SEPARATOR);
        $this->targetPath = rtrim($this->targetPath, DIRECTORY_SEPARATOR);

        $source = new SplFileInfo($this->sourcePath);
        $target = $this->targetPath . DIRECTORY_SEPARATOR . $source->getFilename();
        if($source->isDir() && !file_exists($target)) mkdir($target);
        $this->targetPath = $target;

    }

    public function copy(bool $recursive = false): mixed
    {

        if(file_exists($this->sourcePath) && is_file($this->sourcePath)) {
            $source = new SplFileInfo($this->sourcePath);
            $targetFile = $this->targetPath . '/' . $source->getFilename();
            return  copy($this->sourcePath, $targetFile);
        }

        $this->init();

        $method = __FUNCTION__;

        $files = $this->getFiles($this->sourcePath, $recursive);

        foreach ($files as $file) {
            $sourceFile = $file['path'];
            $targetPath = str_replace( $this->sourcePath, $this->targetPath, $sourceFile);
            if (is_dir($sourceFile)) {
                if ($recursive) {
                    if (!is_dir($targetPath)) {
                        mkdir($targetPath);
                    }
                    $sync = new self($sourceFile, $targetPath);
                    $sync->$method(true);
                }
                continue;
            }

            $this->copyFile($sourceFile, $targetPath);
        }

        return true;
    }

    public function copyFile(string $sourcePath, string $targetPath): mixed
    {
        $status = false;

        if (!file_exists($targetPath) || filemtime($sourcePath) > filemtime($targetPath)) {
            $status = copy($sourcePath, $targetPath);
        }

        return $status;
    }

    public function getFiles(string $path, bool $recursive = false) : array
    {
        $files = [];

        $method = __FUNCTION__;

        $iterator = new DirectoryIterator($path);

        foreach ($iterator as $fileInfo) {

            if ($fileInfo->isDot()) continue;

            $item =  [
                'path' => $fileInfo->getPathname(),
                'name' => $fileInfo->getFilename(),
            ];

            if ($recursive && $fileInfo->isDir()) {
                $item['files'] = $this->$method($path);
            }

            $files[] = $item;

        }

        return $files;
    }
}
