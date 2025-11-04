<?php

namespace Dzion\Core\Container;

use ReflectionClass;
use Exception;

class Container
{
    private static Container|null $instance = null;
    protected static array $params = [];
    private array $bindings = [];
    private array $instances = [];
    private array $aliases = [];

    private function __construct()
    {
    }

    private function __clone()
    {
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // Регистрация зависимости
    public function bind(string $abstract, $concrete = null, bool $shared = false): void
    {
        if ($concrete === null) {
            $concrete = $abstract;
        }

        $this->bindings[$abstract] = [
            'concrete' => $concrete,
            'shared' => $shared
        ];
    }

    // Регистрация синглтона (нестатический метод)
    public function registerSingleton(string $abstract, $concrete = null): void
    {
        $this->bind($abstract, $concrete, true);
    }

    // Регистрация инстанса
    public function instance(string $abstract, $instance): void
    {
        $this->instances[$abstract] = $instance;
    }

    // Создание зависимости с автовайрингом
    public function make(string $abstract)
    {

        // Если уже есть готовый инстанс
        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        // Получаем конфигурацию биндинга
        $binding = $this->bindings[$abstract] ?? null;

        if ($binding === null) {
            // Автоматическое создание через автовайринг
            return $this->build($abstract);
        }

        $concrete = $binding['concrete'];

        // Если передан callable
        if (is_callable($concrete)) {
            $instance = $concrete($this);
        } elseif (is_string($concrete)) {  // Если передан класс
            $instance = $this->build($concrete);
        } else {
            $instance = $concrete;
        }

        // Если shared - сохраняем инстанс
        if ($binding['shared']) {
            $this->instances[$abstract] = $instance;
        }

        return $instance;
    }

    // Автовайринг - автоматическое создание объекта
    private function build(string $class)
    {
        $reflector = new \ReflectionClass($class);

        // Проверяем, можно ли создать инстанс
        if (!$reflector->isInstantiable()) {
            throw new \Exception("Class {$class} is not instantiable");
        }

        // Получаем конструктор
        $constructor = $reflector->getConstructor();

        // Если конструктора нет - просто создаем объект
        if ($constructor === null) {
            return new $class();
        }

        // Получаем параметры конструктора
        $parameters = $constructor->getParameters();
        $dependencies = $this->resolveDependencies($parameters);

        // Создаем объект с зависимостями
        return $reflector->newInstanceArgs($dependencies);
    }

    // Разрешение зависимостей
    private function resolveDependencies(array $parameters): array
    {
        $dependencies = [];

        foreach ($parameters as $parameter) {

            // Получаем тип зависимости
            $type = $parameter->getType();
            $name = $parameter->getName();

            if ($type === null || $type->isBuiltin()) {

                // Примитивные типы или без типа
                if ($parameter->isDefaultValueAvailable()) {
                    $dependencies[] = $parameter->getDefaultValue();
                } elseif ($value = $this->getBindValue($name)) {
                    $value = $value['concrete'] ?? $value;
                    $dependencies[] = $value;
                } elseif (!empty(static::$params[$name])) {
                    $dependencies[] = static::$params[$name];
                } else {
                    throw new \Exception("Cannot resolve dependency \${$name}");
                }

            } else {  // Зависимость - объект
                $typeName = $type->getName();
                $dependencies[] = $this->make($typeName);
            }
        }

        return $dependencies;
    }

    // Проверка существования биндинга
    public function has(string $abstract): bool
    {
        return isset($this->bindings[$abstract]) || isset($this->instances[$abstract]);
    }

    protected function getBindValue(string $abstract): mixed
    {
        return $this->bindings[$abstract] ?? $this->instances[$abstract] ?? false;
    }

    // Статические методы для удобства
    public static function get(string $abstract, array $params = [])
    {
        static::$params = $params;

        return self::getInstance()->make($abstract);
    }

    public static function set(string $abstract, $concrete = null, bool $shared = false): void
    {

        if (is_array($concrete)) {
            self::setInstance($abstract, $concrete);
        } elseif (is_string($concrete) && !class_exists($concrete)) {
            self::setInstance($abstract, $concrete);
        } else {
            self::getInstance()->bind($abstract, $concrete, $shared);
        }

    }

    // Статический метод для синглтона
    public static function singleton(string $abstract, $concrete = null): void
    {
        self::getInstance()->registerSingleton($abstract, $concrete);
    }

    public static function setInstance(string $abstract, $instance): void
    {
        self::getInstance()->instance($abstract, $instance);
    }

    public static function hasBinding(string $abstract): bool
    {
        return self::getInstance()->has($abstract);
    }

}
