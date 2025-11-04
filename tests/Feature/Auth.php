<?php

namespace Tests\Feature;

use PHPUnit\Exception;
use PHPUnit\Framework\TestCase;
use Tests\ServerRequestTrait;

class Auth extends TestCase
{

    use ServerRequestTrait;

    public function setUp(): void
    {
        parent::setUp();

        $this->init();
    }

    public function testRegister(): void
    {

        $data = [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'password' => 'password',
            'password_confirmation' => 'password'
        ];

        $response = $this->send('/api/register', $data, 'POST');
        $result = (array)$response['data'];
        $this->assertArrayHasKey('user', $result);
        $this->assertEquals(true, !empty($result['user']['id']));
        $this->assertEquals(200, $response['response']->getStatusCode());
    }

    public function testLogin(): void
    {

        $data = [
            'email' => 'john.doe@example.com',
            'password' => 'password',
        ];

        $response = $this->send('/api/login', $data, 'POST');
        $result = (array)$response['data'];
        print_r($response['type']);
        $this->assertArrayHasKey('user', $result);
        $this->assertArrayHasKey('token', $result);
        $this->assertEquals(true, !empty($result['user']['id']));
        $this->assertEquals(200, $response['response']->getStatusCode());
    }

}

