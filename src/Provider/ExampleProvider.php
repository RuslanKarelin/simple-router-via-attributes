<?php

namespace App\Provider;

use App\Core\DI\Container;
use App\Core\Interface\IProvider;

class ExampleProvider implements IProvider
{
    public function handle(): void
    {
        Container::getInstance()->singleton('ExampleProvider', 'ExampleProvider');
    }
}
