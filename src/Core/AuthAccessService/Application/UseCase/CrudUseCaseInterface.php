<?php

namespace Dzion\Core\AuthAccessService\Application\UseCase;

interface CrudUseCaseInterface
{

    public function get(mixed $query = null) : mixed;

    public function show(int $id) : mixed;

    public function store(mixed $data) : mixed;

    public function update(int $id, mixed $data) : mixed;

    public function destroy(int $id) : mixed;

}
