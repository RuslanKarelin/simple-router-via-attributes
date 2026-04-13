<?php

namespace App\Core\Interface;

interface IClassParser
{
    public function parseClassByFilePath(string $path): ?string;
}
