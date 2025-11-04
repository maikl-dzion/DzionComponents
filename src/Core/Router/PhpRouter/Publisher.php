<?php

namespace Dzion\Core\Router\PhpRouter;

use Dzion\Core\Response\SymfonyResponse\Response;
use MiladRahimi\PhpRouter\Publisher\Publisher as PublisherInterface;

class Publisher implements PublisherInterface
{

    protected mixed $response;

    protected mixed $output;

    public function getResponse(): mixed
    {
        return $this->response;
    }

    public function publish(mixed $response): void
    {
        $this->output = fopen('php://output', 'a');
        $this->response = $response;
    }

    public function send(): void
    {

        $response = $this->response;

        if ($response instanceof \Psr\Http\Message\ResponseInterface) {

            http_response_code($response->getStatusCode());
            foreach ($response->getHeaders() as $name => $values) {
                @header($name . ': ' . $response->getHeaderLine($name));
            }

            $result = $response->getBody();
        } elseif ($response instanceof Response) {
            $result = $response->getContent();
        } elseif (is_scalar($response)) {
            $result = $response;
        } elseif ($response == null) {
            $result = "";
        } else {
            $result = json_encode($response);
        }

        $output = fopen('php://output', 'a');
        fwrite($output, $result);
        fclose($output);
    }
}
