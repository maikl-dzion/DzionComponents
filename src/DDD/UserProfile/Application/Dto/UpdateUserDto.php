<?php


namespace Dzion\DDD\UserProfile\Application\Dto;

class UpdateUserDto
{

    public function __construct(
        public string $name,
        public string $phone
    )
    {
    }

}
