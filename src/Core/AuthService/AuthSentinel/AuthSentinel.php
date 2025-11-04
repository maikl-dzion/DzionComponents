<?php

namespace Dzion\Core\AuthService\AuthSentinel;

use Cartalyst\Sentinel\Native\SentinelBootstrapper;
use Cartalyst\Sentinel\Native\Facades\Sentinel as SentinelFacade;
use Cartalyst\Sentinel\Sentinel;

class AuthSentinel
{

    protected Sentinel $sentinel;

    public function __construct(protected string $configPath)
    {
        if(!file_exists($configPath)) {
            throw new \Exception('Не найден файл конфигурации');
        }

        $this->sentinel = (new SentinelFacade(new SentinelBootstrapper(
            $configPath
        )))->getSentinel();
    }

    public function create(array $data) : mixed
    {
        return $this->sentinel->create($data);
    }
}
