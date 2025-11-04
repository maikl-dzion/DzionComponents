<?php


namespace Dzion\DDD\FileSystem\Domain\Repository;


interface FileRepositoryInterface
{
    public function get(string $path, bool $recursive = false) : mixed;
}
