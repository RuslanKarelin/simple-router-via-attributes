<?php

namespace App\Core\Interface;

use App\Core\Dto\RouteAttributeDto;

interface IMiddlewareProcess
{
    public function run(RouteAttributeDto $route, IRequest $request): void;
}
