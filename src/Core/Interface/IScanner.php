<?php

namespace App\Core\Interface;

interface IScanner
{
    public const PHP_FILES_PATTERN = '/^.+\.php$/i';

    public function findFiles(string $path, string $pattern): array;
}
