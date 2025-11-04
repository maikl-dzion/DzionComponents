<?php

namespace Dzion\Core\Interfaces;

interface ServiceProviderInterface
{
    public function register() : void ;
    public function boot() : void;
}
