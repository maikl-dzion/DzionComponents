<?php

namespace Tests\Unit;

use Dzion\Core\Jwt\JwtFirebase;
use PHPUnit\Framework\TestCase;

class CommonTest extends TestCase
{

    public function testJwtCreate(): void
    {

        $data = ['name' => 'Maikl', 'id' => 5];

        $jwt = new JwtFirebase('QNevL0tPO16umu0HBWau8zzLeLr6rzCw8Pz5drGqPf0');

        $token = $jwt->create($data);

        // print_r($token);

        $result = $jwt->decode($token);

        // print_r($data);

        $this->assertEquals(true, ($result->data->name == $data['name']) ? true : false);

        //$this->assertTrue(true);
    }
}
