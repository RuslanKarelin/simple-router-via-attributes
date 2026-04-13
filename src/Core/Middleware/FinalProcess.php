<?php

namespace App\Core\Middleware;

use App\Core\Interface\IRequest;
use Closure;

class FinalProcess
{
    public function handle(IRequest $request): Closure
    {
        return function ($request) {
        };
    }
}
