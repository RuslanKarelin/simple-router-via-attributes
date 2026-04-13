<?php

namespace App\Core\Factory;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class TemplateEngineFactory
{
    public static function create(): Environment
    {
        $path = rootPath();
        $loader = new FilesystemLoader($path . $_ENV['TWIG_TEMPLATE_PATH']);

        return new Environment($loader, [
            'cache' => $_ENV['TWIG_CACHE_DISABLED'] ? false : $path . $_ENV['TWIG_CACHE_PATH'],
        ]);
    }
}
