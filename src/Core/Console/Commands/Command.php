<?php

namespace Dzion\Core\Console\Commands;

abstract class Command extends \Symfony\Component\Console\Command\Command
{

    protected function createFile(string $path, mixed $data) : mixed {
        return file_put_contents($path, $data);
    }

    protected function getFile(string $path) : string {
        return file_get_contents($path);
    }

    protected function pregReplaceData(array $replaceData, mixed $data) : mixed {
        return preg_replace(
            array_keys($replaceData),
            array_values($replaceData),
            $data
        );
    }

}
