<?php


namespace Dzion\DDD\FileSystem\Application\Dto;


class FileActionDto
{

    public function __construct(
        public string $path,
        public string $action
    )
    {}

}
