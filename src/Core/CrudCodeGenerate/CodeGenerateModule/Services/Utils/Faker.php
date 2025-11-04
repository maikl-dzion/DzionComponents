<?php

namespace App\CrudCodeGenerate\Infrastructure\Utils;

use Illuminate\Support\Facades\Hash;

class Faker
{

    public static array $fields = [
        'name' => 'fake()->unique()->name',
        'first_name' => 'fake()->unique()->firstName',
        'last_name' => 'fake()->unique()->lastName',
        'description' => 'fake()->unique()->text',
        'body' => 'fake()->unique()->paragraph',
        'title' => 'fake()->unique()->title',
        'subject' => 'fake()->unique()->text(20)',
        'message' => 'fake()->unique()->paragraph',
        'cost' => 'fake()->unique()->randomNumber(4)',
        'value' => 'fake()->unique()->randomNumber(4)',
        'price' => 'fake()->unique()->randomNumber(4)',
        'discount' => 'fake()->unique()->randomNumber(4)',
        'qty' => 'fake()->unique()->randomNumber()',
        'quantity' => 'fake()->unique()->randomNumber()',
        'user' => 'fake()->unique()->randomNumber()',
        'email' => 'fake()->unique()->safeEmail',
        'phone_number' => 'fake()->unique()->phoneNumber',
        'password' => 'fake()->unique()->password',
        'user_id' => 'fake()->unique()->randomNumber()',
        'created_at' => 'now()',
        'updated_at' => 'now()',
        'deleted_at' => 'now()',
        'email_verified_at' => 'now()',
        'created_by' => 'fake()->unique()->randomNumber()',
        'updated_by' => 'fake()->unique()->randomNumber()',
        'deleted_by' => 'fake()->unique()->randomNumber()',
        'country' => 'fake()->unique()->country',
        'city' => 'fake()->unique()->city',
        'currencyCode' => 'fake()->unique()->currencyCode',
        'currency_code' => 'fake()->unique()->currencyCode',
        'address' => 'fake()->unique()->address',
        'integer' => 'fake()->numerify()',
        'text' => 'fake()->text()',
        'string' => 'fake()->name()',
    ];

    public static function getValue(string $name) : string {
        return (isset(self::$fields[$name])) ? self::$fields[$name] : '';
    }

}
