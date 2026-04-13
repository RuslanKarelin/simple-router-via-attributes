<?php

namespace App\Core\Reflect;

use App\Core\Attribute\MapRequestPayload;
use App\Core\Attribute\Middleware;
use App\Core\Attribute\Route;
use App\Core\Dto\MiddlewareAttributeDto;
use App\Core\Dto\RouteAttributeDto;
use App\Core\Interface\IAttributeReader;
use App\Core\Interface\IRequest;
use App\Core\Interface\IRequestPayloadValueResolver;
use ReflectionClass;
use ReflectionException;
use ReflectionParameter;

readonly class AttributeReader implements IAttributeReader
{
    /**
     * @throws ReflectionException
     */
    public function readRoute(string $className): array
    {
        $reflectionClass = new ReflectionClass($className);
        $routeAttributes = [];
        $classAttribute = $reflectionClass->getAttributes(Route::class)[0] ?? null;
        $prefix = $classAttribute ? $classAttribute->newInstance()->path : '';

        foreach ($reflectionClass->getMethods() as $method) {
            $routeAttribute = $method->getAttributes(Route::class)[0] ?? null;

            if ($routeAttribute) {
                /** @var Route $route */
                $route = $routeAttribute->newInstance();
                $routeAttributes[] = new RouteAttributeDto(
                    $prefix . $route->path,
                    $route->method,
                    $className,
                    $method->getName(),
                    $route->parameters
                );
            }
        }

        return $routeAttributes;
    }

    /**
     * @throws ReflectionException
     */
    public function readMiddleware(string $className): array
    {
        $middlewares = [];
        $reflectionClass = new ReflectionClass($className);
        $classAttribute = $reflectionClass->getAttributes(Middleware::class)[0] ?? null;
        $middleware = $classAttribute ? $classAttribute->newInstance()->className : null;

        if ($middleware) {
            $middlewares[] = new MiddlewareAttributeDto(
                $middleware,
                $className
            );
        }

        foreach ($reflectionClass->getMethods() as $method) {
            $attributes = $method->getAttributes(Middleware::class) ?? null;

            if (!is_array($attributes)) {
                continue;
            }

            foreach ($attributes as $attribute) {
                $middleware = $attribute?->newInstance()->className;

                if ($middleware) {
                    $middlewares[] = new MiddlewareAttributeDto(
                        $middleware,
                        $className,
                        $method->getName()
                    );
                    ;
                }
            }
        }

        return $middlewares;
    }

    public function readParameter(ReflectionParameter $parameter, IRequest $request): array
    {
        return array_merge(
            $this->readMapRequestPayload($parameter, $request),
            []
        );
    }

    private function readMapRequestPayload(ReflectionParameter $parameter, IRequest $request): array
    {
        $attribute = $parameter->getAttributes(MapRequestPayload::class)[0] ?? null;

        if ($attribute) {
            /** @var MapRequestPayload $mapRequestPayload */
            $mapRequestPayload = $attribute->newInstance();
            $type = $parameter->getType()?->getName();
            /** @var IRequestPayloadValueResolver $resolver */
            $resolver = new $mapRequestPayload->resolver();

            return [
                $parameter->getName() => $resolver->mapArrayToObject(new $type(), $request)
            ];
        }

        return [];
    }
}
