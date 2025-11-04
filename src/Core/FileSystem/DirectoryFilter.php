<?php

namespace Dzion\Core\FileSystem;

use RecursiveFilterIterator;

class DirectoryFilter extends  RecursiveFilterIterator {

    public static $FILTERS = [
        'node_modules',
        'vendor',
        '.idea',
        '.git',
    ];

    public function accept() : bool {
        return !in_array(
            $this->current()->getFilename(),
            self::$FILTERS,
            true
        );
    }

    public function addFilter(string $name) : void {
        self::$FILTERS[] = $name;
    }

}
