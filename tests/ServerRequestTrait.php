<?php

namespace Tests;

use GuzzleHttp\Client;

use PHPUnit\Exception;

trait ServerRequestTrait
{

    protected Client $client;

    protected string $url = 'http://localhost:8000';

    protected function init(): void
    {
        $this->client = new Client([
            'base_uri' => $this->url,
            'timeout' => 10,
        ]);
    }

    protected function send(string $url, array $data = [], string $method = 'GET'): array
    {
        $data = (!empty($data)) ? ['form_params' => $data] : [];

        $response = $this->client->request($method, $url, $data);

        $code = $response->getStatusCode();
        $type = $response->getHeader('content-type')[0];
        $body = $response->getBody();
        $content = json_decode($response->getBody(true), true);

        return [
            'code' => $code,
            'type' => $type,
            'data' => $content,
            'body' => $body,
            'response' => $response
        ];
    }
}
