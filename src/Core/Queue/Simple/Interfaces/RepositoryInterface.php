<?php

namespace Dzion\Core\Queue\Simple\Interfaces;

interface RepositoryInterface
{
    public function addJob(array $data) : mixed;

    public function getJob() : mixed;

    public function updateJobStatus($data) : mixed;
}
