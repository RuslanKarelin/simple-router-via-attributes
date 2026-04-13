<?php

namespace App\Core\Interface;

interface IRequestPayloadValueResolver
{
    public function mapArrayToObject(mixed $dto, IRequest $request): mixed;
}
