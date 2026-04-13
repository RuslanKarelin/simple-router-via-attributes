<?php

namespace App\Core;

use App\Core\DI\Container;
use App\Core\Dto\AppDto;
use App\Core\Exception\ReflectionException;
use App\Core\Exception\RouteNotFoundException;
use App\Core\Interface\IRequest;
use App\Core\Interface\IResponse;
use App\Core\Interface\IRouter;
use App\Core\Interface\IScanner;

class App
{
    private IRouter $router;

    /**
     * @throws RouteNotFoundException
     */
    public function __construct(private readonly AppDto $appDto)
    {
        $this->init();
    }

    /**
     * @throws ReflectionException
     */
    public function getResponse(): string|IResponse
    {
        $route = $this->router->getCurrentRoute();
        $controller = $this->appDto->reflection->createObject($route->controller);

        if (!method_exists($controller, $route->methodName)) {
            return '';
        }

        $container = Container::getInstance();
        $this->appDto->middlewareProcess->run($route, $container->get(IRequest::class));
        $response = $this->appDto->reflection->handleMethod(
            $controller,
            $route->methodName,
            $this->appDto->attributeReader
        );

        if (!$response instanceof IResponse) {
            return '';
        }

        return $response;
    }

    /**
     * @throws RouteNotFoundException
     */
    private function init(): void
    {
        $this->providerRegister();
        $controllers = $this->appDto->scanner->findFiles(
            $this->appDto->controllerPath,
            IScanner::PHP_FILES_PATTERN
        );

        foreach ($controllers as $controller) {
            $className = $this->appDto->classParser->parseClassByFilePath($controller);

            if ($className !== null) {
                $this->appDto->routeRegister->register($className);
                $this->appDto->middlewareRegister->register($className);
            }
        }

        $this->setRoutes();
        $this->routeMiddlewareResolve();
        $this->router = $this->routeRequestResolve();
    }

    private function setRoutes(): void
    {
        $route = Container::getInstance()->get(IRouter::class);

        foreach ($this->appDto->routeRegister->getRouteList() as $routeDto) {
            $route->setRoute($routeDto);
        }
    }

    private function routeMiddlewareResolve(): void
    {
        $this->appDto->routeMiddlewareResolver->resolve(
            $this->appDto->routeRegister->getRouteList(),
            $this->appDto->middlewareRegister->getMiddlewareList(),
        );
    }

    /**
     * @throws RouteNotFoundException
     */
    private function routeRequestResolve(): IRouter
    {
        $container = Container::getInstance();

        return $this->appDto->routeRequestResolver->resolve(
            $container->get(IRequest::class),
            $container->get(IRouter::class)
        );
    }

    private function providerRegister(): void
    {
        $this->appDto->providerRegister->register();
    }
}
