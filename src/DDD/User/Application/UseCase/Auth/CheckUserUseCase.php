<?php

namespace Dzion\DDD\User\Application\UseCase\Auth;

use Dzion\Core\Jwt\JwtInterface;

class CheckUserUseCase
{

    public function __construct(
        protected JwtInterface $jwt
    )
    {
    }

    public function handle(string $token) : array {

        $decoded = $this->jwt->decode($token);

        if(!empty($decoded->error)) {
            return $this->getResponse( error: $decoded->error);
        }

        $user = (!empty($decoded->data)) ? $decoded->data : null;

        return $this->getResponse($user, $token);
    }

    protected function getResponse(
        mixed  $user = null,
        string $token = '',
        mixed  $error = null
    ) : array {
        return ['user' => $user, 'token' => $token, 'error' => $error];
    }

}
