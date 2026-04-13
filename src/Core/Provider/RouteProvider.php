<?php

namespace App\Core\Provider;

use App\Core\DI\Container;
use App\Core\Interface\IProvider;
use App\Core\Interface\IRouter;
use App\Core\Route\Router;

class RouteProvider implements IProvider
{
    public function handle(): void
    {
        Container::getInstance()->singleton(IRouter::class, new Router());
    }
}
