<?php

namespace Dzion\DDD\FileSystem\Presentation;

use Dzion\Core\FileSystem\V1\FileSystem;
use Dzion\DDD\FileSystem\Application\Commands\Command\FileActionCommand;
use Dzion\DDD\FileSystem\Application\Commands\Handler\FileActionCommandHandler;
use Dzion\DDD\FileSystem\Application\Dto\FileActionDto;
use Dzion\DDD\FileSystem\Application\UseCase\FileActionUseCase;
use Dzion\DDD\FileSystem\Infrastructure\Repository\FileRespository;

class FileSystemActionFactory
{

    public function __construct(protected array $params = [])
    {}

    public function actionFactory(string $path, string $action) : mixed  {

        return new FileActionUseCase(
            new FileRespository(),
            new FileActionDto($path, $action),
            $this->params,
        );
    }

}
