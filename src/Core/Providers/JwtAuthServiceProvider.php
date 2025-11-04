<?php

namespace Dzion\Core\Providers;

use Dzion\Core\Auth\Auth;
use Dzion\Core\Jwt\JwtFirebase;

class JwtAuthServiceProvider extends ServiceProvider
{

    public function register() : void
    {

        $token  = $this->app->get('jwt_token');
        $secret = $this->app->get('jwt_secret');

        if($token) {
            $decoded = (new JwtFirebase($secret))->decode($token);
            if(!empty($decoded->data->id)) {
                Auth::set($decoded->data, $token, true);
            }
        }

    }

}
