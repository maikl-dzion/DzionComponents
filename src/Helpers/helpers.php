<?php

use Dzion\Core\Logger\Logger;

if (! function_exists('env')) {

    function env(string | int $key, mixed $default = null)
    {
        return isset($_ENV[$key]) ? $_ENV[$key] : $default;
    }
}

if (! function_exists('lg')) {
    function lg(mixed $data)
    {
        $out = print_r($data, true);
        echo "<pre>{$out}</pre>";
        die();
    }

}

if (! function_exists('jsonResponse')) {

    function jsonResponse(mixed $data)
    {
        $result = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        return $result;
    }

}

function printErrorHandle(\Throwable $exception, string $logPath, string $title = '') : string {

    $data = ($exception instanceof \Dzion\Core\Exception\ExceptionInterface) ? $exception->data : null;

    $error = [
        'error' => $exception->getMessage(),
        'title' => $title,
        'message' => $exception->getMessage(),
        'code' => $exception->getCode(),
        'line' => $exception->getLine(),
        'file' => $exception->getFile(),
        'data' => $data
    ];

    $result = json_encode($error,  JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    (new Logger($logPath, 'app'))->log($title, $result);

    return $result;
}
