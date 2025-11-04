<?php


namespace Dzion\DDD\FileSystem\Application\Dto;


class FileCopyDto
{
    public function __construct(
        public string $source,
        public string $dest,
        public bool $recursive = true
    )
    {}
}
