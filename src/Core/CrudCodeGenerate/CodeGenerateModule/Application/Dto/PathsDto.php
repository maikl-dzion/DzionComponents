<?php

namespace Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Application\Dto;

class PathsDto
{

    public function __construct(
        public string $apiPath,
        public string $frontPath,
        public string $stubPath,
    )
    {

        if(!file_exists($apiPath)) {
            die('Не найден: $apiPath');
        }

        if(!file_exists($frontPath)) {
            die('Не найден: $frontPath ');
        }

        if(!file_exists($stubPath)) {
            die('Не найден: $stubPath ');
        }
    }

}
