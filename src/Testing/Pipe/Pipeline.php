<?php

namespace Dzion\Testing\Pipe;

use Closure;

class Pipeline
{

    protected mixed $data;
    protected string $method = 'handle';
    protected array $pipes = [];

    public static function make()
    {
        return new static();
    }

    public function setData(mixed $data) : self
    {

        $this->data = $data;
        return $this;
    }

    public function pipe(mixed $pipe) : self
    {
        $this->pipes[] = $pipe;
        return $this;
    }

    public function setPipes(array $pipes) : self
    {
        $this->pipes = $pipes;
        return $this;
    }

    public function setMethod(string $method) : self
    {
        $this->method = $method;
        return $this;
    }

    public function run(Closure $destination)
    {
        $pipeline = $destination;

        $pipes = array_reverse($this->pipes);

        foreach ($pipes as $pipe) {
            $pipeline = function (mixed $data) use ($pipe, $pipeline) {
                return $this->process($pipe, $data, $pipeline);
            };
        }

        return $pipeline($this->data);
    }

    protected function process(mixed $pipe, mixed $data, mixed $next) : mixed
    {
        if (is_callable($pipe)) {
            return $pipe($data, $next);
        }

        $method = $this->method;

        if (is_array($pipe)) {
            $pipe = $pipe[0];
            $method = $pipe[1];
        }

        if (is_object($pipe)) {
            return $pipe->{$method}($data, $next);
        }

        if (is_string($pipe) && class_exists($pipe)) {
            return (new $pipe)->{$method}($data, $next);
        }

        return false;
    }

//    public function runReturn()
//    {
//        return $this->run(function (mixed $data) {
//            return $data;
//        });
//    }
}
