<?php

namespace Dzion\DDD\FileSystem\Infrastructure\Repository;

use Dzion\Core\FileSystem\V1\FileSystem;
use Dzion\DDD\FileSystem\Domain\Repository\FileRepositoryInterface;

class FileRespository implements FileRepositoryInterface
{

    protected FileSystem $fileSystem;

    public function __construct()
    {
        $this->fileSystem = new FileSystem();
    }

    public function get(string $path, bool $recursive = false) : mixed
    {
        return $this->fileSystem->get($path, $recursive);
    }

    public function copy(string $source, string $dest, bool $recursive = true) : mixed
    {
        return $this->fileSystem->copy($source, $dest, $recursive);
    }

    public function destroy(string $path) : mixed
    {
        return $this->fileSystem->destroy($path);
    }

    public function create(string $path, mixed $data = null) : mixed
    {
        return $this->fileSystem->create($path, $data);
    }

    public function read(string $path) : mixed
    {
        return $this->fileSystem->read($path);
    }

    public function find(string $path, string $text) : mixed
    {
        return $this->fileSystem->find($path, $text);
    }

    public function getFileSystem() : mixed
    {
        return $this->fileSystem;
    }

}
