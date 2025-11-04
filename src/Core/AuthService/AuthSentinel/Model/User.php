<?php

namespace Dzion\Core\AuthService\AuthSentinel\Model;

use Cartalyst\Sentinel\Users\EloquentUser;

class User extends EloquentUser
{
	protected $fillable = [
		'email',
		'name',
		'password',
	];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
