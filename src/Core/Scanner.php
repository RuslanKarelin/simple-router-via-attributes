<?php

namespace App\Core;

use App\Core\Interface\IScanner;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RegexIterator;

class Scanner implements IScanner
{
    public const PHP_FILES_PATTERN = '/^.+\.php$/i';

    public function findFiles(string $path, string $pattern): array
    {
        $directory = new RecursiveDirectoryIterator($path);
        $iterator = new RecursiveIteratorIterator($directory);
        $fileIterator = new RegexIterator($iterator, $pattern, RegexIterator::GET_MATCH);
        $files = [];

        foreach ($fileIterator as $file) {
            $files[] = $file[0];
        }

        return $files;
    }
}
