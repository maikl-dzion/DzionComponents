<?php

namespace Dzion\DDD\AuthJwt\Presentation;

use PDO;

class AuthJwtFactory
{

    public static function factory(array $jwtConfig, array $dbConfig = [])  {

        $jwtService = new \Dzion\DDD\AuthJwt\Infrastructure\Service\JwtService(
            new \Dzion\DDD\AuthJwt\Application\Dto\JwtConfigDto(
                accessSecret:  $jwtConfig['access_secret'],
                refreshSecret: $jwtConfig['refresh_secret'],
                accessExpiry:  $jwtConfig['access_expiry'],
                refreshExpiry: $jwtConfig['refresh_expiry'],
            )
        );

        if(empty($dbConfig)) {
            $repository = new \Dzion\DDD\AuthJwt\Infrastructure\Repository\EloquentRepository(
                new \Dzion\Models\Eloquent\User
            );
        } else {
            $dsn = "{$dbConfig['driver']}:host={$dbConfig['host']};dbname={$dbConfig['database']};charset=utf8";
            $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password']);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $repository = new \Dzion\DDD\AuthJwt\Infrastructure\Repository\PdoRepository($pdo);
        }

        return new \Dzion\DDD\AuthJwt\Application\UseCase\AuthUseCase(
            $repository,
            $jwtService
        );
    }

}
