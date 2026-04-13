<?php

namespace App\Core\Interface;

interface IResponse
{
    public function getHeaders(): array;
    public function setHeaders(array $headers): self;
    public function getStatus(): int;
    public function setStatus(int $status): self;
    public function getBody(): string;
    public function setBody(string $body): self;
    public function json(): self;
    public function xml(): self;
    public function textHtml(): self;
    public function textPlain(): self;
    public function setHeader(string $headerName, string $value): self;
}
