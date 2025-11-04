<?php

namespace Dzion\DDD\CreateDddTemplate\Application\Dto;

class CreateDddDto
{

    public function __construct(
        public string $folderName,
        public string $namespace,
        protected array $data,
    )
    {}

}
