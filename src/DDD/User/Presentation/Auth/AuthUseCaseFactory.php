<?php

namespace Dzion\DDD\User\Presentation\Auth;

use Dzion\Core\Mail\Dto\MailConfigDto;
use Dzion\Core\Mail\SendMailer;
use Dzion\Core\Jwt\JwtFirebase;
use Dzion\DDD\User\Application\Dto\AuthDto;
use Dzion\DDD\User\Application\Dto\CreateUserDto;
use Dzion\DDD\User\Application\UseCase\Auth\CheckUserUseCase;
use Dzion\DDD\User\Application\UseCase\Auth\LoginUseCase;
use Dzion\DDD\User\Application\UseCase\CreateUserUseCase;
use Dzion\DDD\User\Application\UseCase\Auth\ForgotPasswordUseCase;
use Dzion\DDD\User\Domain\ValueObject\Name;
use Dzion\DDD\User\Domain\ValueObject\Email;
use Dzion\DDD\User\Domain\ValueObject\Password;
use Dzion\DDD\User\Infrastructure\Repository\EloquentUserRepository;

class AuthUseCaseFactory
{

    public function __construct(
        protected string $secret
    )
    {}

    public function checkUser(string $token) : array {
        return (new CheckUserUseCase(
            new JwtFirebase($this->secret)
        ))->handle($token);
    }

    public function login(array $credentials) : array {
        return (new LoginUseCase(
            new EloquentUserRepository(),
            new JwtFirebase($this->secret)
        ))->handle(new AuthDto(
            new Email($credentials['email']),
            new Password($credentials['password']),
        ));
    }

    public function register(array $credentials) : array {
        return (new CreateUserUseCase(
                    new EloquentUserRepository,
                    new JwtFirebase($this->secret)
                ))->handle(new CreateUserDto(
                    new Name($credentials['name']),
                    new Email($credentials['email']),
                    new Password($credentials['password']),
                    $credentials['password_confirmation'],
                ));
    }

    public function forgotPassword(string $email, array $config = []) : array {

        $mailSender = new SendMailer(new MailConfigDto(
            host: $config['host'],
            username: $config['username'],
            password: $config['password'],
            fromAddress: $config['from_address'],
            port: $config['port'],
            driver: $config['driver'],
            charset: $config['charset'],
            fromName: $config['from_name'],
        ));

        return (new ForgotPasswordUseCase(
            new EloquentUserRepository,
            new JwtFirebase($this->secret),
            $mailSender
        ))->forgotPassword(new Email($email));
    }

    public function resetPassword(array $credentials) : array {

        $code = $credentials['code'];

        return [];

//        return (new LoginUseCase(
//            new EloquentUserRepository(),
//            new JwtFirebase($this->secret)
//        ))->handle(new AuthDto(
//            new Password($credentials['password']),
//            $credentials['password_confirmation'],
//        ));
    }

    public function refreshToken(string $token) : array {
        return [
            'token' => (new JwtFirebase($this->secret))->refresh($token)
        ];
    }

}
