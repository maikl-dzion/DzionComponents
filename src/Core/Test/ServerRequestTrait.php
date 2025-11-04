<?php

namespace Dzion\Core\Test;

use GuzzleHttp\Client;

use PHPUnit\Exception;

trait ServerRequestTrait
{

    protected Client $client;

    protected string $url = 'http://localhost:8000';

    protected function init(string $url = ''): void
    {
        if($url) $this->setUrl($url);

        $this->client = new Client([
            'base_uri' => $this->url,
            'timeout' => 10,
        ]);
    }

    protected function setUrl(string $url): void
    {
        $this->url = $url;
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
