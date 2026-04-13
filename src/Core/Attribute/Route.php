<?php

namespace App\Core\Attribute;

use App\Core\Enum\HttpMethod;
use Attribute;

#[Attribute]
class Route
{
    public function __construct(
        public string $path,
        public string $method = HttpMethod::GET->value,
        public array $parameters = [],
    ) {
    }
}
