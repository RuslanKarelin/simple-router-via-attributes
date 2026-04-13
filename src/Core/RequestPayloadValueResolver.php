<?php

namespace App\Core;

use App\Core\Interface\IRequest;
use App\Core\Interface\IRequestPayloadValueResolver;

class RequestPayloadValueResolver implements IRequestPayloadValueResolver
{
    public function mapArrayToObject(mixed $dto, IRequest $request): mixed
    {
        $data = $request->getBody();

        if (!is_array($data)) {
            return $dto;
        }

        foreach ($request->getBody() as $property => $value) {
            if (property_exists($dto, $property)) {
                $dto->{$property} = $value;
            }
        }

        return $dto;
    }
}
