<?php

namespace Dzion\Core\AuthAccessService\Presentation;

use Dzion\Core\AuthAccessService\Infrastructure\Repository\EloquentCrudRepository;
use Dzion\Models\Eloquent\User;

class Gate
{

    protected static array $rules;

    protected static function factory() : EloquentCrudRepository {
        return new EloquentCrudRepository(
            new User
        );
    }

    public static function defines(array $data) : void
    {

        foreach ($data as $key => $callback) {
            self::define($key, $callback);
        }

    }

    public static function define(string $key, mixed $callback) : void
    {
        self::$rules[$key] = $callback;
    }

    public static function has(string $key) : mixed
    {
        return self::$rules[$key] ?? false;
    }

    public static function allow(string $key, int $user_id) : bool
    {
        $status   = false;
        $callback = self::has($key);
        if($callback) {
            /** @var \Dzion\Core\AuthAccessService\Application\Dto\GateDefineDto $gateDto */
           $gateDto = $callback($user_id);
           if(self::factory()->checkAccessRule(
                user_id:  $gateDto->user_id,
                roleName: $gateDto->roleName,
                permName: $gateDto->permissionName
           ))  $status = true;
        }

        return $status;
    }
}
