<?php

namespace App\Controller;

use App\Core\Attribute\MapRequestPayload;
use App\Core\Attribute\Middleware;
use App\Core\Attribute\Route;
use App\Core\Dto\PathParameterDto;
use App\Core\Enum\HttpMethod;
use App\Core\Enum\PathParameterType;
use App\Core\Interface\IRequest;
use App\Core\Interface\IResponse;
use App\Core\Response;
use App\Dto\ExampleAddDto;
use App\Middleware\ExampleAuth;
use App\Middleware\ExampleValidator;
use Twig\Environment;

#[Route('/example')]
readonly class ExampleController
{
    public function __construct(private Environment $twig)
    {
    }

    #[Route('/add', HttpMethod::POST->value)]
    public function add(#[MapRequestPayload] ExampleAddDto $addDto): IResponse
    {
        return new Response($addDto);
    }

    #[Route(
        '/update/{id}',
        HttpMethod::PUT->value,
        parameters: [
            'id' => new PathParameterDto(
                PathParameterType::INT->value,
                '^[0-9]+$'
            )
        ]
    )]
    public function update(int $id, IRequest $request): IResponse
    {
        $data = array_merge(
            [
                'id' => $id,
            ],
            $request->getBody()
        );

        return new Response($data);
    }

    #[Route(
        '/delete/{id}',
        HttpMethod::DELETE->value,
        parameters: [
            'id' => new PathParameterDto(
                PathParameterType::INT->value,
                '^[0-9]+$'
            )
        ]
    )]
    public function delete(int $id): IResponse
    {
        return new Response('delete issue with id = ' . $id);
    }

    #[Middleware(ExampleAuth::class)]
    #[Middleware(ExampleValidator::class)]
    #[Route(
        '/show/{id}',
        parameters: [
            'id' => new PathParameterDto(
                PathParameterType::INT->value,
                '^[0-9]+$'
            )
        ]
    )]
    public function show(int $id): IResponse
    {
        return new Response(
            $this->twig->render(
                'example_controller_show.html.twig',
                [
                    'content' => 'show issue with id = ' . $id
                ]
            )
        );
    }
}
