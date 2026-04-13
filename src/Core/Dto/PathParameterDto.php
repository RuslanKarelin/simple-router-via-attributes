<?php

namespace App\Core\Dto;

class PathParameterDto
{
    public function __construct(
        public ?int $type = null,
        public ?string $pattern = null,
    ) {
    }
}
