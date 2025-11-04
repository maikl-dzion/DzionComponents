<?php

namespace Dzion\Core\AuthAccessService\Shared\Services\Hydrator;

use ReflectionClass;

class SimpleHydrator
{

    protected static $reflectedProperties = [];

    public function hydrate(array $data, string $abstract): object
    {

        $reflection = new ReflectionClass($abstract);
        $constructor = $reflection->getConstructor();

        $parameters = [];

        if ($constructor) {
            foreach ($constructor->getParameters() as $parameter) {

                $type = $parameter->getType();
                $name = $parameter->getName();
                // $parameterTypeName = $type ? (string) $type->getName() : null;
                $value = null;

                if(isset($data[$name])) {
                    $value = $data[$name];
                } elseif ($parameter->isDefaultValueAvailable()) {
                    $value = $parameter->getDefaultValue();
                }

                $parameters[] = $value;
            }
        }

        return $reflection->newInstance(...$parameters);
    }


    public function extract(object $instance): array
    {
        $data =  [];
        $properties = self::getReflectedProperties($instance);
        foreach ($properties as $property) {
            $data[$property->getName()] = $property->getValue($instance);
        }

        return $data;
    }

    protected static function getReflectedProperties(object $input) : array
    {
        $class = get_class($input);

        if (isset(static::$reflectedProperties[$class])) {
            return static::$reflectedProperties[$class];
        }

        static::$reflectedProperties[$class] = [];

        $reflClass       = new ReflectionClass($class);
        $reflProperties  = $reflClass->getProperties();

        foreach ($reflProperties as $property) {
            $property->setAccessible(true);
            static::$reflectedProperties[$class][$property->getName()] = $property;
        }

        return static::$reflectedProperties[$class];
    }

}
