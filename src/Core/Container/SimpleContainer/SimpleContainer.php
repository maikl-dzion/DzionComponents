<?php

namespace Dzion\Core\Container\SimpleContainer;

use InvalidArgumentException;
use ReflectionException;
use ReflectionNamedType;
use ReflectionUnionType;

use ArrayAccess;
use Closure;
use Exception;
use ReflectionClass;
use ReflectionFunction;
use ReflectionIntersectionType;
use ReflectionMethod;
use ReflectionParameter;
use Psr\Container\ContainerInterface;

class SimpleContainer implements ArrayAccess, ContainerInterface
{

    protected static ServiceContainer $instance;

    protected array $resolved = [];
    protected array $bindings = [];
    protected array $instances = [];
    protected array $aliases = [];
    protected array $extenders = [];
    protected array $reboundCallbacks = [];

    public function bound(string $abstract): bool
    {
        $abstract = $this->normalize($abstract);
        return isset($this->bindings[$abstract]) || isset($this->instances[$abstract]) || $this->isAlias($abstract);
    }

    public function alias(string $abstract, string $alias): void
    {
        if ($alias === $abstract) {
            throw new Exception("[$abstract] is aliased to itself.");
        }

        $this->aliases[$alias] = $this->normalize($abstract);
    }

    public function has(string $id): bool
    {
        return $this->offsetExists($id);
    }

    public function get(string $id)
    {
        return $this[$id];
    }

    public function set(string $abstract, mixed $instance): void
    {

        if(is_array($instance)) {

            $this->instance($abstract, $instance);

        } elseif(is_callable($instance)) {

            $this->singleton($abstract, $instance);

        } elseif(class_exists($instance)) {

            $this->bind($abstract, $instance);

        } else {

            $this->instance($abstract, $instance);

        }

    }

    public function bind($abstract, $concrete = null, bool $shared = false): void
    {
        $abstract = $this->normalize($abstract);

        $concrete = $this->normalize($concrete);

        if (is_array($abstract)) {
            [$abstract, $alias] = $this->extractAlias($abstract);

            $this->alias($abstract, $alias);
        }

        $this->dropStaleInstances($abstract);

        if (is_null($concrete)) {
            $concrete = $abstract;
        }

        if (! $concrete instanceof Closure) {
            $concrete = $this->getClosure($abstract, $concrete);
        }

        $this->bindings[$abstract] = compact('concrete', 'shared');

        if ($this->resolved($abstract)) {
            $this->rebound($abstract);
        }
    }

    public function bindIf(string $abstract, $concrete = null, bool $shared = false): void
    {
        if (! $this->bound($abstract)) {
            $this->bind($abstract, $concrete, $shared);
        }
    }

    public function singleton($abstract, $concrete = null): void
    {
        $this->bind($abstract, $concrete, true);
    }

    public function extend(string $abstract, Closure $closure): void
    {
        $abstract = $this->normalize($abstract);

        if (isset($this->instances[$abstract])) {
            $this->instances[$abstract] = $closure($this->instances[$abstract], $this);

            $this->rebound($abstract);
        } else {
            $this->extenders[$abstract][] = $closure;
        }
    }

    public function call($callback, array $parameters = [], string $defaultMethod = null): mixed
    {
        if ($this->isCallableWithAtSign($callback) || $defaultMethod) {
            return $this->callClass($callback, $parameters, $defaultMethod);
        }

        $dependencies = $this->getMethodDependencies($callback, $parameters);

        return call_user_func_array($callback, $dependencies);
    }

    public function instance(string $abstract, mixed $instance) : void
    {
        $abstract = $this->normalize($abstract);

        if (is_array($abstract)) {
            [$abstract, $alias] = $this->extractAlias($abstract);

            $this->alias($abstract, $alias);
        }

        unset($this->aliases[$abstract]);

        $bound = $this->bound($abstract);

        $this->instances[$abstract] = $instance;

        if ($bound) {
            $this->rebound($abstract);
        }
    }

    public function make(string $abstract, array $parameters = []): mixed
    {
        $abstract = $this->getAlias($this->normalize($abstract));

        if (isset($this->instances[$abstract]) && ! is_null($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        $concrete = $this->getConcrete($abstract);

        if ($this->isBuildable($concrete, $abstract)) {
            $object = $this->build($concrete, $parameters);
        } else {
            $object = $this->make($concrete, $parameters);
        }

        foreach ($this->getExtenders($abstract) as $extender) {
            $object = $extender($object, $this);
        }

        if ($this->isShared($abstract)) {
            $this->instances[$abstract] = $object;
        }

        $this->resolved[$abstract] = true;

        return $object;
    }

    public function build(mixed $concrete, array $parameters = []): mixed
    {
        if ($concrete instanceof Closure) {
            return $concrete($this, $parameters);
        }

        $reflector = new ReflectionClass($concrete);

        if (! $reflector->isInstantiable()) {
            throw new Exception("Target [$concrete] is not instantiable");
        }

        $constructor = $reflector->getConstructor();

        if (is_null($constructor)) {
            return new $concrete();
        }

        $dependencies = $constructor->getParameters();

        $parameters = $this->keyParametersByArgument(
            $dependencies,
            $parameters
        );

        $instances = $this->getDependencies(
            $dependencies,
            $parameters
        );

        return $reflector->newInstanceArgs($instances);
    }

    protected function getDependencies(array $dependencies, array $parameters): array
    {
        $dependenciesArr = [];

        foreach ($dependencies as $parameter) {

            $dependency = $this->getParameterClass($parameter);
            if (array_key_exists($parameter->name, $parameters)) {
                $dependenciesArr[] = $parameters[$parameter->name];
            } elseif (is_null($dependency)) {
                $dependenciesArr[] = $this->resolveNonClass($parameter);
            } else {
                if(is_string($parameter->name) && !class_exists($parameter->name)) {
                    $dependenciesArr[] = $this->get($parameter->name);
                } else {
                    $dependenciesArr[] = $this->resolveClass($parameter);
                }
            }
        }

        return $dependenciesArr;
    }

    public function resolved(string $abstract): bool
    {
        $abstract = $this->normalize($abstract);

        if ($this->isAlias($abstract)) {
            $abstract = $this->getAlias($abstract);
        }

        return isset($this->resolved[$abstract]) || isset($this->instances[$abstract]);
    }

    protected function isCallableWithAtSign(mixed $callback): bool
    {
        return is_string($callback) && str_contains($callback, '@');
    }

    protected function getMethodDependencies(mixed $callback, array $parameters = []): array
    {
        $dependencies = [];

        foreach ($this->getCallReflector($callback)->getParameters() as $parameter) {
            $this->addDependencyForCallParameter($parameter, $parameters, $dependencies);
        }

        return array_merge($dependencies, $parameters);
    }

    protected function getCallReflector(mixed $callback): ReflectionMethod|ReflectionFunction
    {
        if (is_string($callback) && str_contains($callback, '::')) {
            $callback = explode('::', $callback);
        }

        if (is_array($callback)) {
            return new ReflectionMethod($callback[0], $callback[1]);
        }

        return new ReflectionFunction($callback);
    }

    protected function addDependencyForCallParameter(ReflectionParameter $parameter, array &$parameters, array &$dependencies): void
    {
        if (array_key_exists($parameter->name, $parameters)) {
            $dependencies[] = $parameters[$parameter->name];

            unset($parameters[$parameter->name]);
        } elseif ($this->getParameterClass($parameter)) {
            $dependencies[] = $this->make($this->getParameterClass($parameter)->getName());
        } elseif ($parameter->isDefaultValueAvailable()) {
            $dependencies[] = $parameter->getDefaultValue();
        }
    }

    protected function getParameterClass(ReflectionParameter $p) : mixed
    {
        return $p->getType();
    }

    protected function callClass(string $target, array $parameters = [], string $defaultMethod = null): mixed
    {
        $segments = explode('@', $target);

        // If the listener has an @ sign, we will assume it is being used to delimit
        // the class name from the handle method name. This allows for handlers
        // to run multiple handler methods in a single class for convenience.
        $method = count($segments) == 2 ? $segments[1] : $defaultMethod;

        if (is_null($method)) {
            throw new Exception('Method not provided.');
        }

        return $this->call([$this->make($segments[0]), $method], $parameters);
    }


    protected function normalize(mixed $service): mixed
    {
        return is_string($service) ? ltrim($service, '\\') : $service;
    }

    public function isAlias(string $name): bool
    {
        return isset($this->aliases[$this->normalize($name)]);
    }

    protected function extractAlias(array $alias): array
    {
        return [key($alias), current($alias)];
    }

    protected function dropStaleInstances(string $abstract): void
    {
        unset($this->instances[$abstract], $this->aliases[$abstract]);
    }

    protected function getClosure(string $abstract, string $concrete): Closure
    {
        return function ($container, array $parameters = []) use ($abstract, $concrete) {
            $method = ($abstract == $concrete) ? 'build' : 'make';

            return $container->$method($concrete, $parameters);
        };
    }

    public function getAlias(string $abstract): string
    {
        if (! isset($this->aliases[$abstract])) {
            return $abstract;
        }

        return $this->getAlias($this->aliases[$abstract]);
    }

    protected function rebound(string $abstract): void
    {
        $instance = $this->make($abstract);

        foreach ($this->getReboundCallbacks($abstract) as $callback) {
            call_user_func($callback, $this, $instance);
        }
    }

    protected function getExtenders(string $abstract): array
    {
        if (isset($this->extenders[$abstract])) {
            return $this->extenders[$abstract];
        }

        return [];
    }

    protected function isShared(string $abstract): bool
    {
        $abstract = $this->normalize($abstract);

        if (isset($this->instances[$abstract])) {
            return true;
        }

        if (! isset($this->bindings[$abstract]['shared'])) {
            return false;
        }

        return $this->bindings[$abstract]['shared'] === true;
    }

    public function getConcrete(string $abstract): mixed
    {
        if (! isset($this->bindings[$abstract])) {
            return $abstract;
        }

        return $this->bindings[$abstract]['concrete'];
    }

    public function isBuildable(mixed $concrete, string $abstract): bool
    {
        return $concrete === $abstract || $concrete instanceof Closure;
    }

    public function getReboundCallbacks(string $abstract): array
    {
        if (isset($this->reboundCallbacks[$abstract])) {
            return $this->reboundCallbacks[$abstract];
        }

        return [];
    }

    public function keyParametersByArgument(array $dependencies, array $parameters): array
    {
        foreach ($parameters as $key => $value) {
            if (is_numeric($key)) {
                unset($parameters[$key]);

                $parameters[$dependencies[$key]->name] = $value;
            }
        }

        return $parameters;
    }

    protected function resolveNonClass(ReflectionParameter $parameter): mixed
    {
        if ($parameter->isDefaultValueAvailable()) {
            return $parameter->getDefaultValue();
        }

        $message = "Unresolvable dependency resolving [$parameter] in class {$parameter->getDeclaringClass()->getName()}";

        throw new Exception($message);
    }

    protected function resolveClass(ReflectionParameter $parameter): mixed
    {
        try {
            return $this->make($this->getParameterClass($parameter)->getName());
        } catch (Exception $e) {
            if ($parameter->isOptional()) {
                return $parameter->getDefaultValue();
            }

            throw $e;
        }
    }

    public function offsetExists(mixed $offset): bool
    {
        return $this->bound($offset);
    }

    public function offsetGet($offset): mixed
    {
        return $this->make($offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        // If the value is not a Closure, we will make it one. This simply gives
        // more "drop-in" replacement functionality for the Pimple which this
        // container's simplest functions are base modeled and built after.
        if (! $value instanceof Closure) {
            $value = function () use ($value) {
                return $value;
            };
        }

        $this->bind($offset, $value);
    }

    public function offsetUnset(mixed $offset): void
    {
        $key = $this->normalize($offset);

        unset($this->bindings[$key], $this->instances[$key], $this->resolved[$key]);
    }

    public function __get(string $key)
    {
        return $this[$key];
    }

    public function __set(string $key, mixed $value)
    {
        $this[$key] = $value;
    }
}

