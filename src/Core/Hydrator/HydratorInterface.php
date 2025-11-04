<?php

namespace Dzion\Core\Hydrator;

interface HydratorInterface
{
    public function hydrate(array $data, object $instance): object;

    public function extract(object $instance): array;

}
