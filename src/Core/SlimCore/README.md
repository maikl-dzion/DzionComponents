
```

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Routing\RouteCollectorProxy as RouteGroup;

$app = \Dzion\Core\SlimApp\SlimAppFactory::create();

$app->get('/', function (Request $request, Response $response, array $args) use ($app) {
    $response->getBody()->write("home page");
    return $response;
});

$app->run();

```

````
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Routing\RouteCollectorProxy as RouteGroup;
use Slim\Factory\AppFactory;

$app = AppFactory::create();

Route::create($app);

Route::get('/', function (Request $request, Response $response, array $args) {
    $response->getBody()->write("Hello");
    return $response;
});

// Route::app()->run();
Route::run();
