<?php

namespace Dzion\Core\Kernel;

use Dzion\Core\Config\ConfigInterface;

class AppKernel implements AppKernelInterface
{

    public function __construct(
        protected ConfigInterface $config,
        protected string $path = ""
    )
    {

        $this->init();

    }

    protected function init(): void
    {

    }

    public function run(): void
    {

    }
}
