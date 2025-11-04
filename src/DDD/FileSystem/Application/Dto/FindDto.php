<?php


namespace Dzion\DDD\FileSystem\Application\Dto;


class FindDto
{
    public function __construct(
        public string $path,
        public string $findText,
    )
    {}
}
