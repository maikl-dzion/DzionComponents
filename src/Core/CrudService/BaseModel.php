<?php

namespace App\CrudService;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Capsule\Manager as Capsule;
use App\CrudService\Interfaces\ModelInterface;

class BaseModel extends Model implements ModelInterface
{

    protected $fillable = [];

    public function __construct(array $attributes = [])
    {

        if(!empty($attributes['table'])) {
            $this->setTable($attributes['table']);
            unset($attributes['table']);
        }

        parent::__construct($attributes);

    }

    public function getFillable()
    {
        return Capsule::schema()->getColumnListing($this->getTable());
    }
}
