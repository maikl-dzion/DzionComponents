<?php

namespace Dzion\Core\Queue\Simple\Interfaces;

interface JobInterface
{
    public function handle() : mixed;
}
