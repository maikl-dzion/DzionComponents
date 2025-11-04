<?php

namespace Dzion\Core\Queue\Simple;

use Dzion\Core\Queue\Simple\Interfaces\JobInterface;

class Job implements JobInterface
{
    public function __construct(protected mixed $data = [])
    {
    }

    public function handle() : mixed
    {
        return 'completed';
    }

}
