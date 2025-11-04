
## USE

```
 
    $data = [
        'name' => 'Maikl',
        'email' => 'user' .$ch. '@mail.ru',
        'password' => '12345678',
        'password_confirmation' => '12345678',
    ];
    
    class Role {
    
        public function __construct(
            public string $name,
            public string $title,
            public string|null $guard_name = null,
            public string|null $type = null,
            public int $active = 1,
        )
        {}
  
    }

    $model = (new ReflectionHydrator())->hydrate($data, Role::class);

```

