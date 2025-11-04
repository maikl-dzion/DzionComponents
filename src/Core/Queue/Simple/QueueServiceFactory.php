<?php

namespace Dzion\Core\Queue\Simple;


use Dzion\Core\Queue\Simple\Repository\PdoRepository;

class QueueServiceFactory
{

    public function __construct(
        protected array $config
    )
    {}

    public function queue() : Queue
    {
        return new Queue(
            new PdoRepository($this->config)
        );
    }

    public function worker() : Worker
    {
        return new Worker(
            $this->queue()
        );
    }

    public function createJob(string $class, mixed $data, string $channel = 'main') : mixed
    {
        return $this->queue()->addJob($class, $data, $channel);
    }

    public function workerStart(string $channel = 'main') : mixed
    {
        return $this->worker()->start($channel);
    }

}
