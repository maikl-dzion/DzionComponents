<?php


namespace Dzion\DDD\FileSystem\Application\Dto;


class GetFileDto
{
    public function __construct(
        public string $path,
        public bool $recursive = true
    )
    {}
}
