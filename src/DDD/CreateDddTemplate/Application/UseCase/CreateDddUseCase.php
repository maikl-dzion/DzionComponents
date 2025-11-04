<?php

namespace Dzion\DDD\CreateDddTemplate\Application\UseCase;

use Dzion\DDD\CreateDddTemplate\Domain\Repository\RepositoryInterface;

class CreateDddUseCase
{

    public function __construct(
        protected RepositoryInterface $repository
    )
    {}

    public function handle() : mixed
    {
      return [];
    }

    public function create() : mixed  { 
	 return []; 
	 } 
	

}
