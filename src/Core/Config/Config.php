<?php

namespace Dzion\Core\Config;

class Config implements ConfigInterface
{

    public function __construct(protected array $container = [])
    {
    }

    public function set(mixed $option, mixed $value): void
    {
        self::setNestedOption($this->container, $option, $value);
    }

    public function get(mixed $option, mixed $default = null): mixed
    {
        return self::getNestedOption($this->container, $option, $default);
    }

    public function has(mixed $option): mixed
    {
        return self::hasNestedOption($this->container, $option);
    }

    public function setOptions(array $options): void
    {
        foreach ($options as $option => $value) {
            $this->set($option, $value);
        }
    }

    public function getOptions(array $options): array
    {

        $result = [];

        foreach ($options as $option => $default) {
            if (is_numeric($option)) {
                $option = $default;
                $default = null;
            }
            $result[] = $this->get($option, $default);
        }

        return $result;
    }

    public function toArray()
    {
        return $this->container;
    }

    public function load(string $path): self
    {
        if (file_exists($path)) {

            if (is_file($path)) {

                $data = require $path;
                $this->setOptions($data);

            } else {

                foreach (glob($path . '/*.php') as $file) {
                    $keyName = strtolower(str_replace('.php', '', basename($file)));
                    $data = require $file;
                    $this->set($keyName, $data);
                }

            }

        }

        return $this;
    }

    public function unsetOption(mixed $option): void
    {
        self::unsetNestedOption($this->container, $option);
    }

    public function unsetOptions(array $options): void
    {
        foreach ($options as $option) {
            $this->unsetOption($option);
        }
    }

    public static function getNestedOption(&$context, $option, $default = null)
    {

        $delimiter = (str_contains($option, '/')) ? '/' : '.';
        $pieces = explode($delimiter, $option);

        foreach ($pieces as $piece) {
            if (!is_array($context) || !array_key_exists($piece, $context)) {
                return $default;
            }
            $context = &$context[$piece];
        }
        return $context;
    }

    public static function setNestedOption(&$context, $option, $value)
    {
        $pieces = explode('.', $option);
        $total = count($pieces) - 1;
        for ($i = 0; $i <= $total; $i++) {
            if (!is_array($context) || !array_key_exists($pieces[$i], $context)) {
                $context[$pieces[$i]] = $i == $total ? $value : array();
                if ($i == $total) {
                    $context[$pieces[$i]] = $value;
                } else {
                    $context[$pieces[$i]] = array();
                }
            }
            $context = &$context[$pieces[$i]];
        }
    }

    public static function unsetNestedOption(&$context, $option)
    {
        $pieces = explode('.', $option);
        $total = count($pieces) - 1;
        for ($i = 0; $i <= $total; $i++) {
            if (is_array($context) && array_key_exists($pieces[$i], $context)) {
                if ($i == $total) {
                    unset($context[$pieces[$i]]);
                } else {
                    $context = &$context[$pieces[$i]];
                }
            }
        }
    }

    public static function hasNestedOption(&$context, $option)
    {
        $pieces = explode('.', $option);
        foreach ($pieces as $piece) {
            if (!array_key_exists($piece, $context)) {
                return false;
            }
        }
        return true;
    }

    public static function fromСamelСase($input, $separator = '_')
    {
        preg_match_all('!([A-Z][A-Z0-9]*(?=$|[A-Z][a-z0-9])|[A-Za-z][a-z0-9]+)!', $input, $matches);
        $ret = $matches[0];
        foreach ($ret as &$match) {
            $match = $match == strtoupper($match) ? strtolower($match) : lcfirst($match);
        }
        return implode($separator, $ret);
    }
}
