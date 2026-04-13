<?php

namespace App\Core\Middleware;

use App\Core\Dto\MiddlewareAttributeDto;
use App\Core\Dto\RouteAttributeDto;
use App\Core\Interface\IMiddleware;
use App\Core\Interface\IMiddlewareProcess;
use App\Core\Interface\IRequest;

class MiddlewareProcess implements IMiddlewareProcess
{
    public function run(RouteAttributeDto $route, IRequest $request): void
    {
        $finalProcess = new FinalProcess();
        $next = $finalProcess->handle($request);

        /** @var MiddlewareAttributeDto $middlewareDto */
        foreach (array_reverse($route->middlewares) as $middlewareDto) {
            /** @var IMiddleware $middleware */
            $middleware = new $middlewareDto->className();
            $next = fn($request) => $middleware->handle($request, $next);
        }

        $next($request);
    }
}
