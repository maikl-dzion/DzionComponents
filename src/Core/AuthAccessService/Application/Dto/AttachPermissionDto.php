<?php


namespace Dzion\Core\AuthAccessService\Application\Dto;


class AttachPermissionDto
{

    public function __construct(
        public int $role_id,
        public int $permission_id,
    )
    {
    }

}
