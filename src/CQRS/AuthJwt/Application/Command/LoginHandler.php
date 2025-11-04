<?php

namespace Dzion\CQRS\AuthJwt\Application\Command;

use Symfony\Component\Messenger\Handler\MessageHandlerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

use Dzion\CQRS\AuthJwt\Application\Query\GetUserByCredentialsQuery;
use Dzion\CQRS\AuthJwt\Infrastructure\Service\JWTService;
use Dzion\CQRS\AuthJwt\ValueObject\TokensPair;

class LoginHandler implements MessageHandlerInterface
{
    public function __construct(
        private MessageBusInterface $queryBus,
        private JWTService $jwtService,
        private RefreshTokenRepository $refreshTokenRepository
    ) {}

    public function __invoke(LoginCommand $command): TokensPair
    {
        // Выполняем запрос для получения пользователя
        $envelope = $this->queryBus->dispatch(new GetUserByCredentialsQuery($command->credentials));

        /** @var HandledStamp $stamp */
        $stamp = $envelope->last(HandledStamp::class);
        $user = $stamp->getResult();

        if (!$user) {
            throw new \RuntimeException('Invalid credentials');
        }

        // Генерируем токены
        $tokens = $this->jwtService->generateTokens($user['id'], $user['email'], $user['role']);

        // Сохраняем refresh токен
        $this->refreshTokenRepository->save(
            $user['id'],
            $tokens->refreshToken,
            new \DateTimeImmutable('+' . $this->jwtService->getRefreshExpiry() . ' seconds')
        );

        return $tokens;
    }
}
