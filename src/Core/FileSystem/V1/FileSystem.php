<?php

namespace Dzion\Core\FileSystem\V1;

use DirectoryIterator;
use SplFileInfo;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;

use Dzion\Core\FileSystem\V1\Tools\FileSyncService;
use Dzion\Core\FileSystem\Finder;

class FileSystem implements \Dzion\Core\FileSystem\FileRepositoryInterface
{

    public function __construct(
        protected string $path = ''
    ) {
        $this->path = rtrim($path, DIRECTORY_SEPARATOR);
    }

    public function find(string $path, string $findText, array $filters = []): mixed
    {
        $path = ($path) ?? $this->path;

        $result = (new Finder($filters))->find(path: $path, findText: $findText);

        return $result;
    }

    public function create(string $path = '', mixed $data = null): mixed
    {
        $path = ($path) ?? $this->path;

        if (file_exists($path)) return false;

        if($data === null) {
            if (!is_dir($path)) return mkdir($path);
        } else {
            return file_put_contents($path, $data);
        }

        return false;
    }

    public function read(string $path = ''): mixed
    {
        $path = ($path) ?? $this->path;

        $result = (file_exists($path) && is_file($path)) ? file_get_contents($path) : null;

        return $result;
    }

    public function copy(string $source, string $dest, bool $recursive = false): mixed
    {
        return (new FileSyncService(
            sourcePath: $source,
            targetPath: $dest,
        ))->copy(recursive: $recursive);
    }

    public function destroy(string $path = ''): mixed
    {

        if($path) $this->path = $path;

        if(file_exists($this->path) && is_file($this->path)) {
            return unlink($this->path);
        }

        $result = $this->recursiveDestroy($this->path);

        return $result;
    }

    public function get(string $path = '', bool $recursive = false): array
    {
        $files = [];

        $method = __FUNCTION__;

        if($path) $this->path = rtrim($path, DIRECTORY_SEPARATOR);

        $iterator = new DirectoryIterator($this->path);

        foreach ($iterator as $fileInfo) {

            if ($fileInfo->isDot()) continue;

            $curPath = $fileInfo->getRealPath();
            $childFiles = [];

            if ($recursive && $fileInfo->isDir()) {
                $childFiles = (new self($curPath))->$method($curPath, true);
            }

            $files[] = $this->toArray($fileInfo, $childFiles);
        }

        $directories = $_files = [];

        foreach ($files as $item) {
            if($item['type'] == 'dir') $directories[] = $item;
            else $_files[] = $item;
        }

        $files = array_merge($directories, $_files);

        return $files;
    }

    protected function toArray(SplFileInfo $fileInfo, array $files = []): array
    {
        $mimeType = null;
        if (function_exists('mime_content_type')) {
            $mimeType =  mime_content_type($fileInfo->getRealPath()) ?: null;
        }

        $type = $fileInfo->isDir() ? 'dir' : 'file';

        return [
            'type'    => $type,
            'real_path'    => $fileInfo->getPathname(),
            'path'    => $fileInfo->getPathname(),
            'name'    => $fileInfo->getFilename(),
            'is_dir'  => $fileInfo->isDir(),
            'size'    => $fileInfo->isFile() ? $fileInfo->getSize() : null,
            'size_kb' => $fileInfo->isFile() ? round($fileInfo->getSize() / 1024, 2) : null,
            'size_mb' => $fileInfo->isFile() ? round($fileInfo->getSize() / 1024 / 1024, 2) : null,
            'extension'     => $fileInfo->getExtension(),
            'basename'      => $fileInfo->getBasename(),
            'last_modified' => date('Y-m-d H:i:s', $fileInfo->getMTime()),
            'created_dt'    => date('Y-m-d H:i:s', $fileInfo->getCTime()),
            'mime_type'     => $mimeType,
            'files'         => $files,
        ];
    }

    protected function recursiveDestroy(string $path, bool $fileOnly = false) : bool
    {

        $method = __FUNCTION__;

        $dir = realpath($path);

        if (is_dir($dir)) {

            $iterator = new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS);
            $files = new RecursiveIteratorIterator($iterator, RecursiveIteratorIterator::CHILD_FIRST);
            foreach ($files as $file) {
                if ($file->isDir()) {
                    $this->$method($file->getRealPath(), $fileOnly);
                } elseif ($file->isFile()) {
                    unlink($file->getRealPath());
                }
            }

            if ($fileOnly === false) {
                rmdir($dir);
            }

            return true;
        }

        return false;
    }

//    public function searchByPattern(string $pattern, bool $recursive = false): array
//    {
//        $regexPattern = '/' . str_replace(['*', '?'], ['.*', '.'], preg_quote($pattern, '/')) . '/i';
//
//        $dir = new RecursiveDirectoryIterator($this->path);
//        if ($recursive) {
//            $iterator = new RecursiveIteratorIterator($dir, RecursiveIteratorIterator::SELF_FIRST);
//        } else {
//            $iterator = new IteratorIterator($dir);
//        }
//        $iterator = new RegexIterator($iterator, $regexPattern, RegexIterator::MATCH);
//
//        $files = [];
//
//        foreach ($iterator as $fileInfo) {
//            if ($fileInfo->isFile()) {
//                $files[] = self::splInfoToArray(new SplFileInfo($fileInfo));
//            }
//        }
//        return $files;
//    }
//
//    public function searchByExtension(string $extension,bool $recursive = false): array
//    {
//        return $this->searchByPattern("*.$extension", $recursive);
//    }
}
