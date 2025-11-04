<?php

namespace Dzion\CQRS\AuthJwt\Presentation;

class AuthFactory
{
    public function __construct(
        // private MessageBusInterface $commandBus
    ) {}

    public function login(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $credentials = new UserCredentials($data['email'], $data['password']);

        $envelope = $this->commandBus->dispatch(new LoginCommand($credentials));
        $tokens = $envelope->last(HandledStamp::class)->getResult();

        return new JsonResponse([
            'access_token' => $tokens->accessToken,
            'refresh_token' => $tokens->refreshToken,
            'expires_in' => 3600
        ]);
    }

    public function refresh(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $refreshToken = $data['refresh_token'] ?? '';

        $envelope = $this->commandBus->dispatch(new RefreshTokenCommand($refreshToken));
        $tokens = $envelope->last(HandledStamp::class)->getResult();

        return new JsonResponse([
            'access_token' => $tokens->accessToken,
            'refresh_token' => $tokens->refreshToken,
            'expires_in' => 3600
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $refreshToken = json_decode($request->getContent(), true)['refresh_token'] ?? '';
        $this->commandBus->dispatch(new LogoutCommand($refreshToken));

        return new JsonResponse(['message' => 'Successfully logged out']);
    }
}
