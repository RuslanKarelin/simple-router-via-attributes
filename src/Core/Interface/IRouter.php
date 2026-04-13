<?php

namespace App\Core\Interface;

use App\Core\Dto\RouteAttributeDto;

interface IRouter
{
    public function setRoute(RouteAttributeDto $dto): void;
    public function getCurrentRoute(): ?RouteAttributeDto;
    public function getRouteList(): array;
    public function setCurrentRoute(RouteAttributeDto $dto): void;
}
