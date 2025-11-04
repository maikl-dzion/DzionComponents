<?php

namespace Dzion\Core\Database\Dto;

class DbConfigDto
{

    public function __construct(
        public string $host,
        public string $database,
        public string $username,
        public string $password,
        public int $port = 3306,
        public string $driver = 'mysql',
        public string $charset = 'utf8',
    ) {

    }

}
