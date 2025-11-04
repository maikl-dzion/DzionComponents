<?php

namespace Dzion\DDD\User\Application\UseCase\Auth;

use Dzion\Core\Jwt\JwtInterface;
use Dzion\Core\Mail\SendMailerInterface;
use Dzion\DDD\User\Domain\Repository\UserRepository;

class ForgotPasswordUseCase
{

    public function __construct(
        protected UserRepository $repository,
        protected JwtInterface $jwt,
        protected SendMailerInterface $mail,
    )
    {}

    public function forgotPassword(string $email) : array {

        $user = $this->repository->findByEmail($email);

        if(empty($user))  {
            return $this->getResponse(error: ['message' => 'Не найден такой пользователь']);
        }

        $code = rand(100, 2500);
        $result = $this->repository->savePasswordResetCode($email, $code);
        $message = "Код для смены пароля: $code";
        $status = $this->sendEmail($email, $message);

        return ['result' => $result, 'error' => null, 'mail' => $status];
    }

    public function resetPassword(string $email) {

    }

    protected function sendEmail(string $email, string $content) : mixed {

        return $this->mail
            ->setBodyHtml($content, 'Код для смены пароля', '')
            ->send($email);
    }

//    protected function getResponse(
//        mixed  $user = null,
//        string $token = '',
//        mixed  $error = null
//    ) : array {
//        return ['user' => $user, 'token' => $token, 'error' => $error];
//    }

}
