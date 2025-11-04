<?php

namespace Dzion\Core\Jwt;

use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use DateTime;
use stdClass;

class JwtFirebase implements JwtInterface
{

    protected string $algorithm = 'HS256';
    protected int $ttl = 60 + 60 + 60;
    protected int $leeway = 60;
    protected int $refreshTtl = 60 * 24 * 30;

    public function __construct(protected string $secret)
    {
        JWT::$leeway = $this->leeway;
    }

    public function create(mixed $payload, mixed $key = null, mixed $head = null): string
    {
        $now = new DateTime;

        $payload = [
            'jti' => base64_encode(random_bytes(16)),
            'iss' => $_SERVER['SERVER_NAME'], //  сервер, который выдаёт токены
            'aud' => $_SERVER['HTTP_HOST'],   // аналогичный адрес (для генерации access и refresh используют два разных сервера)
            'iat' => $now->getTimestamp(),    // time()  дата создание
            'nbf' => $now->getTimestamp(),
            'exp' => $now->modify("+{$this->ttl} minutes")->getTimestamp(),
            'data' => $payload,
        ];

        return JWT::encode($payload, $this->secret, $this->algorithm, $key, $head);
    }

    public function decode(string $token): stdClass
    {

        $data = new stdClass();

        try {
            $data = JWT::decode($token, new Key($this->secret, $this->algorithm));
        } catch (ExpiredException $exception) {
            $data->error = ['message' =>  $exception->getMessage()];
        } catch (\Exception $exception) {
            $data->error = ['message' =>  $exception->getMessage()];
        }

        return $data;
    }

    public function sign(string $value): string
    {
        return JWT::sign($value, $this->secret, $this->algorithm);
    }

    public function refresh(string $token): string
    {
        JWT::$leeway = 720000;
        $decoded = JWT::decode($token, new Key($this->secret, $this->algorithm));
        JWT::$leeway = $this->leeway;
        return $this->create($decoded->data);
    }
}
