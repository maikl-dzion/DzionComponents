<?php

namespace Dzion\Core\CrudCodeGenerate\CodeGenerateModule\Services;

class StringUtils
{

    public static function toSnakeCase(string $input): string
    {
        return strtolower(
            preg_replace_callback(
                '/(?<!^)[A-Z]/',
                function ($match) {
                    return '_' . $match[0];
                },
                $input
            )
        );
    }

    public static function toKebabCase(string $input): string
    {
        return strtolower(
            preg_replace_callback(
                '/(?<!^)[A-Z]/',
                function ($match) {
                    return '-' . $match[0];
                },
                $input
            )
        );
    }

    public static function pluralize(string $word): string {
        $lastChar = substr($word, -1);

        if ($lastChar === 'y') {
            return substr($word, 0, -1) . 'ies';
        } elseif ($lastChar === 's' || $lastChar === 'x' || $lastChar === 'o') {
            return $word . 'es';
        }
        else {
            return $word . 's';
        }
    }

}
