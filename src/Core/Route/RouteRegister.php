<?php

namespace App\Core\Route;

use App\Core\Interface\IAttributeReader;
use App\Core\Interface\IRouteRegister;

class RouteRegister implements IRouteRegister
{
    private array $routeList = [];
    public function __construct(private readonly IAttributeReader $attributeReader)
    {
    }

    public function register(string $className): void
    {
        $routeList = $this->attributeReader->readRoute($className);
        $this->routeList = array_merge($this->routeList, $routeList);
    }

    public function getRouteList(): array
    {
        return $this->routeList;
    }
}
