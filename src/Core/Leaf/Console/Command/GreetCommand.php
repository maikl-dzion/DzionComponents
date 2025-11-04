<?php

namespace Dzion\Core\Leaf\Console\Command;

use Dzion\Core\Leaf\Console\Utils\Command;
use Dzion\Core\Leaf\Console\Utils\Style;

class GreetCommand extends Command
{
    protected string $signature = 'greet {name}';

    protected string $description = 'Greet a user';

    public function handle()
    {
        $name = $this->argument('name');
        $this->write("Hello, {$name}!");
    }
}
