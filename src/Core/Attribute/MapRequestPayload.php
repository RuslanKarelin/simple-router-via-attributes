<?php

namespace App\Core\Attribute;

use App\Core\RequestPayloadValueResolver;
use Attribute;

#[Attribute(Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
class MapRequestPayload
{
    public function __construct(public string $resolver = RequestPayloadValueResolver::class)
    {
    }
}
