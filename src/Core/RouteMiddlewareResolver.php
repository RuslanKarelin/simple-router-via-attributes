<?php

namespace App\Core;

use App\Core\Dto\MiddlewareAttributeDto;
use App\Core\Dto\RouteAttributeDto;

readonly class RouteMiddlewareResolver
{
    public function resolve(array $routeList, array $middlewareList): void
    {
        /** @var RouteAttributeDto $dto */
        foreach ($routeList as $dto) {
            $dto->middlewares = array_filter(
                $middlewareList,
                function (MiddlewareAttributeDto $middleware) use ($dto) {
                    if (
                        ($middleware->controller === $dto->controller && $middleware->methodName === null)
                        || (
                            $middleware->controller === $dto->controller
                            && $middleware->methodName === $dto->methodName
                        )
                    ) {
                        return true;
                    }

                    return false;
                }
            );
        }
    }
}
