<?php

namespace App\Middleware;

use App\Core\Interface\IMiddleware;
use App\Core\Interface\IRequest;
use Closure;

class ExampleValidator implements IMiddleware
{
    public function handle(IRequest $request, Closure $next)
    {
        return $next($request);
    }
}
