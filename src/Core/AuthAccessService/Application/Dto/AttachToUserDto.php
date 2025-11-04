<?php


namespace Dzion\Core\AuthAccessService\Application\Dto;


class AttachToUserDto
{
    public function __construct(
        public int $role_id,
        public int $user_id,
    )
    {
    }
}
