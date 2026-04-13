<?php

namespace App\Core\Middleware;

use App\Core\Interface\IAttributeReader;
use App\Core\Interface\IMiddlewareRegister;

class MiddlewareRegister implements IMiddlewareRegister
{
    private array $middlewareList = [];

    public function __construct(
        private readonly IAttributeReader $attributeReader,
    ) {
    }

    public function register(string $className): void
    {
        $this->middlewareList = array_merge($this->attributeReader->readMiddleware($className), $this->middlewareList);
    }

    public function getMiddlewareList(): array
    {
        return $this->middlewareList;
    }
}
