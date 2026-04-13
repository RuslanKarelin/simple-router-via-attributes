<?php

namespace App\Core\Dto;

class MiddlewareAttributeDto
{
    public function __construct(
        public ?string $className = null,
        public ?string $controller = null,
        public ?string $methodName = null,
    ) {
    }
}
