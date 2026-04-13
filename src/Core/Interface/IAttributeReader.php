<?php

namespace App\Core\Interface;

interface IAttributeReader
{
    public function readRoute(string $className): array;
    public function readMiddleware(string $className): array;
}
