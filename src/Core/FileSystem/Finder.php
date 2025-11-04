<?php

namespace Dzion\Core\FileSystem;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

class Finder
{

    public function __construct(
        protected array $filters = []
    ) {
    }

    public function find(string $path, string $findText) : array
    {
        $result = [];

        $directory = new RecursiveDirectoryIterator($path);
        $filter    = new DirectoryFilter($directory);
        if(!empty($this->filters)) {
            foreach ($this->filters as $name) {
                $filter->addFilter($name);
            }
        }

        $iterator  = new RecursiveIteratorIterator(
            $filter,
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $filePath => $fileInfo) {
            if(!is_file($filePath)) continue;
            $fileContent = file_get_contents($filePath);
            if(!str_contains($fileContent, $findText))  continue;
            $result[] = $this->setResult($fileInfo, $findText);
        }

        return $result;
    }

    protected function setResult(SplFileInfo $fileInfo, string $searchValue) : array {

        $lines = [];
        $realPath = $fileInfo->getRealPath();
        $list = file($realPath);

        foreach ($list as $key => $line) {
            if(!str_contains($line, $searchValue))  continue;
            $lines[$key+1] = $line;
        }

        return [
            'path'      => $realPath,
            'real_path' => $realPath,
            'name'      =>  $fileInfo->getFilename(),
            'size'      =>  $fileInfo->getSize(),
            'lines'     =>  $lines,
        ];
    }

}
