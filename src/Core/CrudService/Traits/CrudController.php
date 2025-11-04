<?php

namespace App\CrudService\Traits;

use Psr\Container\ContainerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ResponseInterface AS Response;
use Psr\Http\Message\ServerRequestInterface AS Request;

use App\CrudService\BaseModel;
use App\CrudService\BaseRepository;
use App\CrudService\Interfaces\ModelInterface;
use App\CrudService\Interfaces\RepositoryInterface;

trait CrudController
{

    protected ContainerInterface $app;
    protected RepositoryInterface $repository;
    protected ModelInterface $model;

    public function __construct(
        ContainerInterface $app,
        BaseRepository $repository
    ) {
        $fields = array_keys($this->fields);
        $model = (new BaseModel(['table' => $this->table]));
        $this->init($app, $repository, $model);
    }

    protected function setModel(ModelInterface $model) : void {
        $this->model = $model;
    }

    protected function init(ContainerInterface $app, RepositoryInterface $repository, ModelInterface $model) {
        $this->setModel($model);
        $this->app = $app;
        $this->repository = $repository;
        $this->repository->setModel($this->model);
        $this->repository->setContainer($this->app);
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];
        $data = $this->repository->show($id);
        return $this->json($data);
    }

    public function destroy(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];
        $data = $this->repository->destroy($id);
        return $this->json($data);
    }

    public function index(Request $request, Response $response, array $args): Response
    {
        $queryFields = [];
        $data = $this->repository->index($queryFields);
        return $this->json($data);
    }

    public function update(Request $request, Response $response, array $args): Response
    {

        $id = $args['id'];
        $requestBody = $request->getParsedBody();
        $data = $this->requestBodyFormat($requestBody);
        $result = $this->repository->update($id, $data);
        return $this->json(['create' => $result, 'message' => 'Успешное обновление']);
    }

    public function store(Request $request, Response $response, array $args): Response
    {
        $requestBody = $request->getParsedBody();
        $data = $this->requestBodyFormat($requestBody);
        $result = $this->repository->create($data);
        return $this->json(['create' => $result, 'message' => 'Успешное создание']);
    }

    protected function requestBodyFormat(array $requestBody) : array {

        $data = [];

        foreach ($this->fields as $name => $field) {
            if(!isset($requestBody[$name])) continue;

            $value = $requestBody[$name];
            if(!empty($field['type'])) {
                $validClass = $field['type'];
                $value = (new $validClass($value))->value;
            }
            $data[$name] = $value;
        }

        return $data;
    }

//    protected function json(Response $response, mixed $data) : Response {
//        $response->getBody()->write(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
//        return $response;
//    }

//    protected function json(mixed $data) : ResponseInterface {
//        $response = $this->app->get(ResponseInterface::class);
//        $response->getBody()->write(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
//        return $response;
//    }

}
