<?php


namespace Dzion\Core\Mail\Dto;


class MailConfigDto
{

    public function __construct(
        public string $host,
        public string $username,
        public string $password,
        public string $fromAddress,
        public int $port = 465,
        public string $driver = 'smtp',
        public string $charset = 'UTF-8',
        public string $fromName = '',
    )
    {
    }

}
