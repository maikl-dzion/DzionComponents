
````

class UploadAvatar
{
    public function handle(mixed $data, \Closure $next) : mixed
    {
        if(!empty($data['file'])) {
            $path = $data['file'];
            $data['path'] = $path;
        }

        return $next($data);
    }
}

class CreateUser
{
    public function handle(mixed $data, \Closure $next) : mixed
    {


        $path = $data['path'] ?? '';
        $name = $data['name'] ?? '';
        $email = $data['email'] ?? '';

        if($name || $email) {
            $message = 'создан пользователь ' . $name;
            $data['events'][] = $message;
        }

        $result = [
           'name'  =>  $name,
           'path'  =>  $path,
           'email' =>  $email,
        ];

        $data['result'] = $result;

        return $next($data);
    }
}

class UserRegisterEvent
{
    public function handle(mixed $data, \Closure $next) : mixed
    {
        if(!empty($data['result']['email'])) {
            $email = $data['result']['email'];
            $data['events'][] = 'Письмо отправлено на ' . $email;
        }

        return $next($data);
    }
}

$result = \Dzion\Testing\Pipe\Pipeline::make()
    ->setData([
        'file' => 'avatar.jpg',
        'name' => 'Maikl',
        'email' => 'dzion67@mail.ru'
    ])->setPipes([
        UploadAvatar::class,
        CreateUser::class,
        UserRegisterEvent::class
    ])->run(function (mixed $data) {
        return $data;
    });

