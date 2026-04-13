<?php

namespace App\Core\Dto;

class RouteAttributeDto
{
    public function __construct(
        public ?string $path = null,
        public ?string $method = null,
        public ?string $controller = null,
        public ?string $methodName = null,
        public array $parameters = [],
        public array $middlewares = [],
    ) {
    }
}
