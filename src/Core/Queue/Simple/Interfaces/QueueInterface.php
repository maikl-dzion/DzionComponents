<?php

namespace Dzion\Core\Queue\Simple\Interfaces;

interface QueueInterface
{
    // Обработка задач из очереди
    public function process() : array;

    // Добавление задачи в очередь
    public function addJob(string $type, mixed $data, string $channel = 'main') : mixed;
}
