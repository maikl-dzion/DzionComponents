
```

use Dzion\Core\Leaf\Container\ServiceContainer;

class Mail {

    public function __construct(
        protected string $email
    ) {
    }

}


class Permission {

    public function __construct(
        protected string $perm
    ) {
    }

}


class Role {

    public function __construct(
        protected string $name,
        protected Permission $permission
    ) {
    }

}

class User {

    public function __construct(
        protected array $config,
        protected string $username,
        protected int $age,
        protected Role $role
    ) {
    }
}

$container = new ServiceContainer();


$container->set('v2', function (ServiceContainer $app) {
    return new Role($app->get('name'), $app->get(Permission::class));
});
$container->set('user_class', User::class);
$container->set('str', 'param1');
$container->set('arr', ['arr1']);

$container->instance('email', 'dzion67@mail.ru');
$container->instance('password', '1234');
$container->instance('user', 'root');
$container->instance('name', 'admin');
$container->instance('username', 'Maikl222');
$container->instance('perm', 'delete');
$container->instance('age', 55);
$container->instance('config', ['charset' => 'utf-8']);

// $container->instance('mail', new Mail('ggg'));

// $container->bind(User::class, User::class);
$container->singleton(Permission::class, Permission::class);
//$container->singleton(Role::class, function (ServiceContainer $app) {
//    return new Role($app->get('name'), $app->get(Permission::class));
//});

lg([
//    $container->get('mail'),
//    $container->get('str'),
//    $container->get('arr'),
//    $container->get('user_class'),
//    $container->get('v2'),
//    $container->get('config')['charset'],
    $container->get('config'),
    $container->get('password'),
    $container->get('mail'),
    $container->get(User::class),
    $container->get(Permission::class),
    $container->get(Role::class),
]);