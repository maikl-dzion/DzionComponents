<?php

namespace Dzion\Core\Queue\Simple;

use Dzion\Core\Queue\Simple\Interfaces\RepositoryInterface;
use Dzion\Core\Queue\Simple\Interfaces\QueueInterface;

class Queue implements QueueInterface
{

    public function __construct(
        protected RepositoryInterface $repository
    )
    {
    }

    // Добавление задачи в очередь
    public function addJob(string $type, mixed $data, string $channel = 'main') : mixed {

        if(is_array($data)) $data = json_encode($data, JSON_UNESCAPED_UNICODE);

        return $this->repository->addJob([
            ':type' => $type,
            ':data' => $data,
            ':status' => 'pending',
            ':channal' => $channel
        ]);
    }

    // Обработка задач из очереди
    public function process(string $channel = 'main') : array
    {

        $job = $this->repository->getJob();

        $status = -1;

        $result = null;

        if (!empty($job['id'])) {

            $this->repository->updateJobStatus([
                ':status' => 'processing',
                ':id' => $job['id']
            ]);

            $status = 'completed';
            $class  = $job['type'];
            if(class_exists($class)) {
                $data  = (array)json_decode($job['data']);
                $status = (new $class($data))->handle();
            }

            $result = $this->repository->updateJobStatus([
                ':status' => $status,
                ':id' => $job['id']
            ]);
        }

        return [
            'status' => $status,
            'result' => $result
        ];
    }

}
