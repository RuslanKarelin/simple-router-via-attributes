<?php

namespace App\Core\Dto;

use App\Core\DI\Reflection;
use App\Core\Interface\IClassParser;
use App\Core\Interface\IMiddlewareRegister;
use App\Core\Interface\IProviderRegister;
use App\Core\Interface\IRouteRegister;
use App\Core\Interface\IScanner;
use App\Core\Middleware\MiddlewareProcess;
use App\Core\Reflect\AttributeReader;
use App\Core\Route\RouteRequestResolver;
use App\Core\RouteMiddlewareResolver;

class AppDto
{
    public function __construct(
        public string $controllerPath,
        public IProviderRegister $providerRegister,
        public IMiddlewareRegister $middlewareRegister,
        public IRouteRegister $routeRegister,
        public IScanner $scanner,
        public IClassParser $classParser,
        public RouteMiddlewareResolver $routeMiddlewareResolver,
        public RouteRequestResolver $routeRequestResolver,
        public MiddlewareProcess $middlewareProcess,
        public Reflection $reflection,
        public AttributeReader $attributeReader,
    ) {
    }
}
