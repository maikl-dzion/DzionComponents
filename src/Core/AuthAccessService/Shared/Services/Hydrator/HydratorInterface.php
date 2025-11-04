<?php

namespace Dzion\Core\AuthAccessService\Shared\Services\Hydrator;

interface HydratorInterface
{
    public function hydrate(array $data, object $instance): object;

    public function extract(object $instance): array;

}
