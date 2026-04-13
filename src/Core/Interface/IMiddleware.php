<?php

namespace App\Core\Interface;

use Closure;

interface IMiddleware
{
    public function handle(IRequest $request, Closure $next);
}
