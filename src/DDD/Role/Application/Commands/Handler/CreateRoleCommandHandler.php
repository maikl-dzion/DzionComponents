<?php

namespace Dzion\DDD\Role\Application\Commands\Handler;

use Dzion\DDD\Role\Application\Commands\Command\CreateRoleCommand;
use Dzion\DDD\Role\Domain\Entity\Role;
use Dzion\DDD\Shared\Domain\Repository\RepositoryInterface;

class CreateRoleCommandHandler
{

    public function __construct(
        protected RepositoryInterface $repository
    )
    {}

    public function handle(CreateRoleCommand $command): mixed
    {
        return $this->repository->create(
            (new Role(
                $command->name,
                $command->type,
            ))->toArray()
        );
    }

}
