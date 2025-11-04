<?php

namespace Dzion\DDD\CreateDddTemplate\Domain\Entity;

class DddItem
{
    public function __construct(
        public string $folderName,
        public string $namespace,
        protected array $dto = [] ,
        protected array $entity = [] ,
        protected array $useCase = [] ,
    )
    {}

}
