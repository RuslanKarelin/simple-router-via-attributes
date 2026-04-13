<?php

namespace App\Core\Factory;

use App\Core\ClassParser;
use App\Core\DI\Reflection;
use App\Core\Dto\AppDto;
use App\Core\Middleware\MiddlewareProcess;
use App\Core\Middleware\MiddlewareRegister;
use App\Core\Provider\ProviderRegister;
use App\Core\Reflect\AttributeReader;
use App\Core\Route\RouteRegister;
use App\Core\Route\RouteRequestResolver;
use App\Core\RouteMiddlewareResolver;
use App\Core\Scanner;

class AppDtoFactory
{
    public static function create(): AppDto
    {
        $attributeReader = new AttributeReader();

        return new AppDto(
            rootPath() . $_ENV['CONTROLLER_PATH'],
            new ProviderRegister(),
            new MiddlewareRegister($attributeReader),
            new RouteRegister($attributeReader),
            new Scanner(),
            new ClassParser(),
            new RouteMiddlewareResolver(),
            new RouteRequestResolver(),
            new MiddlewareProcess(),
            new Reflection(),
            $attributeReader,
        );
    }
}
