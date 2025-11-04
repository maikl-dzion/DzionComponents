<?php

namespace Dzion\Core\AuthAccessService\Shared\Services\Hydrator;

use ReflectionClass;
use ReflectionException;
use ReflectionProperty;

class ReflectionHydrator implements HydratorInterface
{

    protected static $reflectedProperties = [];

    public function extract(object $instance): array
    {
        $data =  [];
        $properties = self::getReflectedProperties($instance);
        foreach ($properties as $property) {
            $data[$property->getName()] = $property->getValue($instance);
        }

        return $data;
    }

    public function hydrate(array $data, object | string $instance): object
    {


        if(is_object($instance)) {

            $reflProperties = self::getReflectedProperties($instance);

            foreach ($data as $key => $value) {
                if (isset($reflProperties[$key])) {
                    $reflProperties[$key]->setValue($instance, $value);
                }
            }

            return $instance;
        }

        $constructor = (new ReflectionClass($instance))->getConstructor();
        $parameters = $constructor->getParameters();

        $arguments = [];
        foreach ($parameters as $param) {

            $name = $param->getName();

            if(isset($data[$name])) {
                $value = $data[$name];
            } else {
                $value = $param->getDefaultValue();
            }

            $arguments[] = $value;
        }

        return new $instance(...$arguments);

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




