<?php

namespace Dzion\Core\Logger;

use Exception;

class Logger implements LoggerInterface
{

    protected string $timeFormat = 'Y-m-d H:i:s';

    public function __construct(
        protected string $path,
        protected string $fileName = 'log_',
    ){}

    public function emergency($message): void
    {
        $this->log(__FUNCTION__, $message);
    }

    public function alert($message): void
    {
        $this->log(__FUNCTION__, $message);
    }

    public function critical($message): void
    {
        $this->log(__FUNCTION__, $message);
    }

    public function error($message): void
    {
        $this->log(__FUNCTION__, $message);
    }

    public function warning($message): void
    {
        $this->log(__FUNCTION__, $message);
    }

    public function notice($message): void
    {
        $this->log(__FUNCTION__, $message);
    }

    public function info($message): void
    {
        $this->log(__FUNCTION__, $message);
    }

    public function debug($message): void
    {
        $this->log(__FUNCTION__, $message);
    }

    public function log(string $level, mixed $message) : mixed
    {
        if (!is_string($message)) {
            $message = print_r($message, true);
        }

        $text = '[' . date($this->timeFormat, time()) . '][' . strtoupper($level) . '] --> ' . $message . PHP_EOL;

        return $this->save($text);
    }

    protected function save(string $text): mixed
    {
        $path = $this->path .'/'. $this->fileName . '__' . date('Y-m-d') . '.log';

        if(file_exists($path)) {
            $data = file_get_contents($path);
            $text = $text . $data;
        }

        $status = file_put_contents($path, $text);

        if ($status === false) {
            throw new Exception(
                'Oppss! Log file not created.',
                'Can you check chmod settings to save log file in log directory, please?'
            );
        }

        return $status;
    }
}
