<?php

namespace App\Core\Provider;

use App\Core\DI\Container;
use App\Core\Interface\IProvider;
use App\Core\Interface\IRequest;
use App\Core\Request;

class RequestProvider implements IProvider
{
    public function handle(): void
    {
        Container::getInstance()->singleton(IRequest::class, new Request());
    }
}
