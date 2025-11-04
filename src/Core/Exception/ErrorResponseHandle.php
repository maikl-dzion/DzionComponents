<?php

namespace Dzion\Core\Exception;

use Dzion\Core\Logger\Logger;

class ErrorResponseHandle
{

    protected array $response;

    public function __construct(protected \Throwable $exception, protected string $logPath)
    {
    }

    public function handle() : array
    {

        $data = ($this->exception instanceof \Dzion\Core\Exception\ExceptionInterface) ? $this->exception->getData() : [];

        $this->response = [
            'message' => $this->exception->getMessage(),
            'file' => $this->exception->getFile(),
            'line' => $this->exception->getLine(),
            'code' => $this->exception->getCode(),
            'data' => $data,
        ];

        (new Logger($this->logPath, 'app'))->log('ErrorResponseHandle', $this->response);

        return $this->response;
    }

    public function json() {
        return json_encode([
            'error' => $this->handle()
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

}
