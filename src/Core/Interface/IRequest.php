<?php

namespace App\Core\Interface;

interface IRequest
{
    public function getPath(): string;
    public function setPath(string $path): void;
    public function getMethod(): string;
    public function setMethod(string $method): void;
    public function getQuery(): array;
    public function getHeaders(): array;
    public function getBody(): ?array;
    public function getFiles(): array;
    public function getPathParameters(): array;
    public function setPathParameters(array $pathParameters): void;
    public function contentTypeIsJson(): bool;
    public function contentTypeIsXml(): bool;
    public function contentTypeIsHtml(): bool;
    public function contentTypeIsText(): bool;
}
