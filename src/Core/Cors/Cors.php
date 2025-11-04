<?php

namespace Dzion\Core\Cors;

class Cors
{

    public function __construct(
        protected array $allowedOrigins = ['*'],
        protected array $allowedMethods = ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        protected array $allowedHeaders = ['*'],
        protected bool $allowedCredentials = true,
        protected int   $maxAge = 3600,
        protected array $exposeHeaders = []
    )
    {
    }

    public function handle() : void
    {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

        if (in_array('*', $this->allowedOrigins) || in_array($origin, $this->allowedOrigins)) {
            header("Access-Control-Allow-Origin: " . ($origin ?: '*'));
        }

        header('Access-Control-Allow-Credentials:' . $this->allowedCredentials);

        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {

            if (!empty($this->allowedMethods)) {
                header('Access-Control-Allow-Methods: ' . implode(', ', $this->allowedMethods));
            }

            if (!empty($this->allowedHeaders)) {
                header('Access-Control-Allow-Headers: ' . implode(', ', $this->allowedHeaders));
            }

            if (!empty($this->exposeHeaders)) {
                header('Access-Control-Expose-Headers: ' . implode(', ', $this->exposeHeaders));
            }

            header('Access-Control-Max-Age: ' . $this->maxAge);
            http_response_code(200);
            exit;
        }


        if (!empty($this->allowedHeaders)) {
            header('Access-Control-Allow-Headers: ' . implode(', ', $this->allowedHeaders));
        }

        if (!empty($this->exposeHeaders)) {
            header('Access-Control-Expose-Headers: ' . implode(', ', $this->exposeHeaders));
        }
    }
}
