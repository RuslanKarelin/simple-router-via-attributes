<?php

namespace App\Core\Provider;

use App\Core\DI\Container;
use App\Core\Interface\IProvider;
use App\Core\Interface\IResponse;
use App\Core\Response;

class ResponseProvider implements IProvider
{
    public function handle(): void
    {
        Container::getInstance()->singleton(IResponse::class, new Response());
    }
}
