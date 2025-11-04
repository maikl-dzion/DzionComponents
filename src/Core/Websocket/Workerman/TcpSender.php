<?php

namespace Dzion\Core\Websocket\Workerman;

use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Throwable;

class TcpSender
{

    public function __construct(
        protected int $tcpPort,
        protected string $ipAddress = '127.0.0.1',
    )
    {
    }

    public function send(string $type, array $data = [], array $idList = []) : int | bool
    {

        $url = "tcp://{$this->ipAddress}:{$this->tcpPort}";
        $instance = stream_socket_client($url, $errno, $errstr);

        $data = [
            'id_list' => $idList,
            'type'    => $type,
            'data'    => $data,
        ];

        $status = fwrite($instance, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");

        fclose($instance);

        return $status;

    }
}
