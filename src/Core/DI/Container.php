<?php

namespace App\Core\DI;

class Container
{
    private static ?Container $staticInstance = null;
    private array $instances = [];
    private function __construct()
    {
    }

    public static function getInstances(): array
    {
        return static::getInstance()->instances;
    }

    public static function getInstance(): Container
    {
        if (!static::$staticInstance) {
            static::$staticInstance = new static();
        }

        return static::$staticInstance;
    }

    public function singleton(string $className, mixed $instance): void
    {
        static::getInstance()->instances[$className] = $instance;
    }

    public function get(string $className): mixed
    {
        $instances = static::getInstance()->instances;

        if (isset($instances[$className])) {
            return $instances[$className];
        }

        return null;
    }
}
