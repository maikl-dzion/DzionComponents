<?php

namespace Dzion\Core\Websocket\Workerman;

use Dzion\Core\Websocket\WebsocketInterface;
use Workerman\Connection\TcpConnection;
use Workerman\Protocols\Http\Request;
use Workerman\Worker;

class Server implements WebsocketInterface
{

    // protected Logger $logger;
    protected Worker $webSocket;
    protected Worker $tcpSocket;
    protected $connections = [];

    public function __construct(
        protected int $wsPort,
        protected int $tcpPort,
        protected string $logPath,
        protected string $ipAddress = '127.0.0.1'
    )
    {
    }

    public function start() {

        $url = "websocket://{$this->ipAddress}:{$this->wsPort}";
        $this->webSocket = new Worker($url);

        $this->webSocket->onWorkerStart = function () {
            $this->tcpSocketStart();
        };

        $this->webSocket->onConnect = function ($connection) {
            $connection->onWebSocketConnect = function ($connection, Request $request) {
                $userId = $request->get('user_id');
                // $this->_print(['GET', $userId]);
                if (!empty($userId)) {
                    $this->_print(['Успешное подключение', $userId]);
                    $this->connections[$connection->id] = $userId;
                }
            };
        };

        $this->webSocket->onMessage = function ($connection, $data) {
            $data = json_decode($data, true);
            $sendData = $this->dataFormat($data);
            $connection->send($sendData);
            $this->_print(['Получено сообщение по Websocket', $data]);
        };

        $this->webSocket->onClose = function ($connection) {
            if (isset($this->connections[$connection->id])) {
                unset($this->connections[$connection->id]);
            }
        };

        Worker::runAll();

    }

    protected function tcpSocketStart() {

        $url = "tcp://{$this->ipAddress}:{$this->tcpPort}";
        $this->tcpSocket = new Worker($url);

        $this->tcpSocket->count = 4;

        $this->tcpSocket->onMessage = function ($connection, $data) {

            if ($connection) {

                $data = json_decode($data, true);

                $sendData = $this->dataFormat([
                    'type' => $data['type'],
                    'data' => $data['data'],
                ]);

                $idList = $data['id_list'];

                $this->_print(['Получено сообщение по TCP', $sendData]);

                if(!empty($idList)) {
                    // Отправляем сообщение пользователю по user_id
                    foreach ($idList as $id) {
                        foreach ($this->connections as $connectId => $userId) {
                            if($id != $userId) continue;

                            foreach ($this->webSocket->connections as $socketId => $socket)  {
                                if($connectId != $socketId) continue;
                                $this->_print(['Отправляем пользователю', $id]);
                                $socket->send($sendData);
                            }
                        }
                    }

                } else {
                    // Отправляем сообщение всем пользователям
                    foreach ($this->webSocket->connections as $connect) {
                        /** @var TcpConnection $webconnection */
                        $connect->send($sendData);
                    }
                }
            }
        };

        $this->tcpSocket->listen();
    }

    protected function dataFormat(mixed $data) : mixed {
        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    protected function _print(mixed $data) {
        print_r($data);
    }

}
