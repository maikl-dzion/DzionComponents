<?php

namespace Dzion\Core\Response\SymfonyResponse;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Illuminate\View\Factory;
use Illuminate\View\View;

class Response extends SymfonyResponse implements \Dzion\Core\Response\ResponseInterface
{

    // protected bool $json = false;

    public function __construct(mixed $content = '', int $status = 200, array $headers = [])
    {
        parent::__construct($content, $status, $headers);

        $this->setCharset('utf-8');
        $this->headers->set('Content-Type', 'text/html; charset=' . $this->getCharset());
        $this->headers->set('Cache-Control', 'no-cache, no-store');
    }

    public function json(array|object|null $data = null, int $statusCode = 200): self
    {
        if (is_null($data)) {
            $data = [];
        }

        $this->setContent(json_encode($data));
        $this->setStatusCode($statusCode);
        $this->headers->set('Content-Type', 'application/json; charset=' . $this->getCharset());

        return $this;
    }


    public function header(array|string $key, string|null $value = null): self
    {
        if (is_array($key) && !empty($key)) {
            foreach ($key as $k => $v) {
                $this->headers->set($k, $v);
            }
        } elseif (is_string($key) && !empty($key)) {
            $this->headers->set($key, $value);
        }

        return $this;
    }


    public function view(string $page, array $data = []): self
    {
        $this->setContent($data);

        return $this;
    }

    public function blade(Factory | View $blade): self
    {
        $this->setContent($blade->render());
        return $this;
    }

    public function redirect(string $url, int $status = 302, array $headers = []) : RedirectResponse
    {
        return new RedirectResponse($url, $status, $headers);
    }

}
