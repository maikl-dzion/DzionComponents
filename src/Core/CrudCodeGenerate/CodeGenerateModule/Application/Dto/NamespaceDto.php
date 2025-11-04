<?php

namespace Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Application\Dto;

class NamespaceDto
{

    public function __construct(
        public string $appNamespace,
        public string $baseNamespace,
    )
    {
    }

}
