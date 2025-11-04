<?php


namespace Dzion\DDD\FileSystem\Application\UseCase;


use Dzion\DDD\FileSystem\Application\Dto\FileActionDto;
use Dzion\DDD\FileSystem\Application\Dto\FindDto;
use Dzion\DDD\FileSystem\Application\Dto\GetFileDto;
use Dzion\DDD\FileSystem\Domain\Repository\FileRepositoryInterface;
use Dzion\DDD\FileSystem\Application\Dto\FileCopyDto;

class FileActionUseCase
{

    public function __construct(
        protected FileRepositoryInterface $repository,
        protected FileActionDto $actionDto,
        protected array $params = [],
    )
    {}

//    public function copy(FileCopyDto $dto) {
//        return  $this->repository->copy(
//            source:    $dto->source,
//            dest:      $dto->dest,
//            recursive: $dto->recursive,
//        );
//    }
//
//    public function get(GetFileDto $dto) {
//        return  $this->repository->get(
//            path:    $dto->path,
//            recursive: $dto->recursive,
//        );
//    }
//
//    public function find(FindDto $dto) {
//        return  $this->repository->find(
//            path:    $dto->path,
//            text: $dto->findText,
//        );
//    }

    public function handle(mixed $data = null) : mixed
    {
        $result = null;


        switch ($this->actionDto->action) {

            case 'find' : $result = $this->repository->find($this->actionDto->path, $data['text']); break;

            case 'show' : $result = $this->repository->read($this->actionDto->path); break;

            case 'get'  :
                $recursive = !empty($data['recursive']) ? $data['recursive'] :  false;
                $result = $this->repository->get($this->actionDto->path, $recursive); break;

            case 'copy' : $result = $this->repository->copy(
                                        source:    $data['source_path'],
                                        dest:      $data['dest_path'],
                                        recursive: isset($data['recursive']) ?? true,
                                     );
            break;

            case 'destroy' : $result = $this->repository->destroy($this->actionDto->path); break;

            case 'create'  :
                $data = !empty($data['data']) ? $data['data'] :  null;
                $result = $this->repository->create($this->actionDto->path, $data); break;
        }

        return $result;
    }

}
