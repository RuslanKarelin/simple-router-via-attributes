<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/app.php';

use App\Core\App;
use App\Core\DI\Container;
use App\Core\Exception\RouteNotFoundException;
use App\Core\Factory\AppDtoFactory;
use App\Core\Factory\TemplateEngineFactory;
use App\Core\Interface\IRequest;
use App\Core\Response;
use Dotenv\Dotenv;

try {
    $dotenv = Dotenv::createImmutable(rootPath());
    $dotenv->load();
    echo (new App(AppDtoFactory::create()))->getResponse();
} catch (RouteNotFoundException|Throwable $exception) {
    $request = Container::getInstance()->get(IRequest::class);
    echo (new Response(
        TemplateEngineFactory::create()->render(
            $exception instanceof RouteNotFoundException ? 'errors/404.html.twig' : 'errors/error.html.twig',
            [
                'exception' => $exception,
                'request' => $request
            ]
        )
    ))->setStatus($exception->getCode());
}