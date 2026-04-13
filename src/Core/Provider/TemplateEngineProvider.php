<?php

namespace App\Core\Provider;

use App\Core\DI\Container;
use App\Core\Factory\TemplateEngineFactory;
use App\Core\Interface\IProvider;
use Twig\Environment;

class TemplateEngineProvider implements IProvider
{
    public function handle(): void
    {
        Container::getInstance()->singleton(Environment::class, TemplateEngineFactory::create());
    }
}
