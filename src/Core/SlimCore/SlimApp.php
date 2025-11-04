<?php

namespace Dzion\Core\SlimCore;

use Slim\App;

class SlimApp extends App
{

    public function controller(string $pattern, mixed $controller) : void
    {
        $this->any($pattern . '[/{action}]', function ($request, $response, $args) use ($controller) {
            $action = $args['action'] ?? 'index';
            $controllerInstance = new $controller();
            return $controllerInstance->$action($request, $response, $args);
        });
    }

    public function resource(string $pattern, mixed $controller) : void
    {
        $this->get($pattern, $controller . ':index');
        $this->get($pattern . '/create', $controller . ':create');
        $this->post($pattern, $controller . ':store');
        $this->get($pattern . '/{id}', $controller . ':show');
        $this->get($pattern . '/{id}/edit', $controller . ':edit');
        $this->put($pattern . '/{id}', $controller . ':update');
        $this->delete($pattern . '/{id}', $controller . ':destroy');
    }

}
