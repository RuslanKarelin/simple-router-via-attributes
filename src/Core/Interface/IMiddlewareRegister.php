<?php

namespace App\Core\Interface;

interface IMiddlewareRegister
{
    public function register(string $className): void;
    public function getMiddlewareList(): array;
}
