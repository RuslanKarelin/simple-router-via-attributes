<?php

namespace App\Core\Route;

use App\Core\Dto\RouteAttributeDto;
use App\Core\Enum\PathParameterType;
use App\Core\Exception\RouteNotFoundException;
use App\Core\Interface\InterfaceData;
use App\Core\Interface\IRequest;
use App\Core\Interface\IRouter;

readonly class RouteRequestResolver
{
    private IRouter $router;

    /**
     * @throws RouteNotFoundException
     */
    public function resolve(IRequest $request, IRouter $router): IRouter
    {
        $this->router = $router;
        /** @var RouteAttributeDto $route */
        $route = $this->getRoute($request);

        if ($route === null && $route?->controller === null && $route?->methodName === null) {
            throw new RouteNotFoundException();
        }

        $this->router->setCurrentRoute($route);

        return $this->router;
    }

    private function getRoute(IRequest $request): ?RouteAttributeDto
    {
        $method = $request->getMethod();
        $path = $request->getPath();
        $pathParameters = [];
        $routeList = $this->router->getRouteList();

        if (isset($routeList[$method][$path])) {
            return $routeList[$method][$path];
        }

        if (!isset($routeList[$method])) {
            return null;
        }

        $pathList = explode(InterfaceData::URL_SEPARATOR, $path);
        $routes = array_filter(
            $routeList[$method],
            function ($routeDto) use ($pathList, &$pathParameters) {
                $routeList = explode(InterfaceData::URL_SEPARATOR, $routeDto->path);

                foreach ($routeList as $key => $segmentRoutePath) {
                    $segmentPath = $pathList[$key];

                    if (
                        count($pathList) !== count($routeList)
                        || (
                            $segmentRoutePath !== $segmentPath
                            && (
                                strlen($segmentRoutePath) > 0
                                && $segmentRoutePath[0] !== InterfaceData::START_PARAM
                                && !str_ends_with($segmentRoutePath, InterfaceData::END_PARAM)
                            )
                        )
                    ) {
                        return false;
                    }

                    if (
                        strlen($segmentRoutePath) > 0
                        && $segmentRoutePath[0] === InterfaceData::START_PARAM
                        && str_ends_with($segmentRoutePath, InterfaceData::END_PARAM)
                    ) {
                        $parameter = str_replace(
                            [InterfaceData::START_PARAM, InterfaceData::END_PARAM],
                            ['', ''],
                            $segmentRoutePath
                        );

                        if (isset($routeDto->parameters[$parameter])) {
                            $pattern = $routeDto->parameters[$parameter]->pattern;
                            $type = $routeDto->parameters[$parameter]->type;

                            if ($pattern !== null && !preg_match('#' . $pattern . '#', $segmentPath)) {
                                return false;
                            }

                            if ($type !== null) {
                                $segmentPath = match ($type) {
                                    PathParameterType::INT->value => (int)$segmentPath,
                                    default => $segmentPath,
                                };
                            }
                        }

                        $pathParameters[$parameter] = $segmentPath;
                    }
                }

                return true;
            }
        );

        if ($routes === []) {
            return null;
        }

        $request->setPathParameters($pathParameters);

        return array_shift($routes);
    }
}
