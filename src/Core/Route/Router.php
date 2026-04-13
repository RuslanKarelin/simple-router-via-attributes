<?php

namespace App\Core\Route;

use App\Core\Dto\RouteAttributeDto;
use App\Core\Interface\IRouter;

class Router implements IRouter
{
    private array $routeList = [];
    private ?RouteAttributeDto $currentRoute = null;

    public function setRoute(RouteAttributeDto $dto): void
    {
        if (!isset($this->routeList[$dto->method])) {
            $this->routeList[$dto->method] = [];
        }

        if (!isset($this->routeList[$dto->method][$dto->path])) {
            $this->routeList[$dto->method][$dto->path] = $dto;
        }
    }

    public function getCurrentRoute(): ?RouteAttributeDto
    {
        return $this->currentRoute;
    }

    public function getRouteList(): array
    {
        return $this->routeList;
    }

    public function setCurrentRoute(RouteAttributeDto $dto): void
    {
        $this->currentRoute = $dto;
    }
}
