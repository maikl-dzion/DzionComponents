<?php

namespace Dzion\Core\Auth;

class Auth
{

    public static  bool $status = false;
    public static  string | null $token = null;
    public static  mixed $user = null;

    static public function user() : mixed  {
        return self::$user;
    }

    static public function set(mixed $user, string $token, bool $status) : void {
        self::$user   = $user;
        self::$token  = $token;
        self::$status = $status;
    }

    static public function delete() : void {
        self::$user   = null;
        self::$token  = null;
        self::$status = false;
    }

}
