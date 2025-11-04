<?php

namespace Dzion\Core\AuthAccessService\Infrastructure\Models\Eloquent;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'type',
    ];

}
