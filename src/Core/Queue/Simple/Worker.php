<?php

namespace Dzion\Core\Queue\Simple;

use Dzion\Core\Queue\Simple\Interfaces\RepositoryInterface;
use Dzion\Core\Queue\Simple\Interfaces\QueueInterface;

class Worker
{

    public function __construct(
        protected QueueInterface $queue,
    )
    {}

    public function start(string $channel = 'main') : void
    {
        while(true) {

            $job = $this->queue->process($channel);

            usleep(50);
        }
    }

}
