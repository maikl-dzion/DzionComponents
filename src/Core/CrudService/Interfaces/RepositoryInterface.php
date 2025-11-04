<?php

namespace App\CrudService\Interfaces;

interface RepositoryInterface
{
    public function create(array $data) : mixed;
}
