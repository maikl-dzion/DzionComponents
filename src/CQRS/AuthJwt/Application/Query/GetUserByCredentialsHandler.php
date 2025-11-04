<?php


namespace Dzion\CQRS\AuthJwt\Application\Query;

use Symfony\Component\Messenger\Handler\MessageHandlerInterface;

class GetUserByCredentialsHandler implements MessageHandlerInterface
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function __invoke(GetUserByCredentialsQuery $query): ?array
    {
        return $this->userRepository->findByCredentials(
            $query->credentials->email,
            $query->credentials->password
        );
    }
}
