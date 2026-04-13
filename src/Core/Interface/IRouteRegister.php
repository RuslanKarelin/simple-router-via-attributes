<?php

namespace App\Core\Interface;

interface IRouteRegister
{
    public function register(string $className): void;
    public function getRouteList(): array;
}
