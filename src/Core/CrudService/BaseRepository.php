<?php

namespace App\CrudService;

use App\CrudService\Interfaces\RepositoryInterface;
use App\CrudService\Crud\Traits\CrudRepository;

class BaseRepository implements RepositoryInterface
{

    use CrudRepository;

}
