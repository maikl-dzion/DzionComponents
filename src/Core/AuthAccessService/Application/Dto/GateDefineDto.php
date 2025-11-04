<?php


namespace Dzion\Core\AuthAccessService\Application\Dto;


class GateDefineDto
{

    public function __construct(
        public int $user_id,
        public string $roleName,
        public string $permissionName,
    )
    {
    }

}
