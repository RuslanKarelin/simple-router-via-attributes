<?php

namespace App\Core;

use App\Core\DI\Container;
use App\Core\Enum\HttpStatusCode;
use App\Core\Interface\IRequest;
use App\Core\Interface\IResponse;

class Response implements IResponse
{
    private array $headers;
    private string $body = '';
    private int $status;
    private IRequest $request;

    public function __construct(string|array|object $body = null)
    {
        $this->request = Container::getInstance()->get(IRequest::class);
        $this->setContentType();
        $this->status = HttpStatusCode::OK->value;

        if ($body !== null) {
            $this->setBody($body);
        }
    }

    public function __toString(): string
    {
        return $this->body;
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function setHeaders(array $headers): self
    {
        $this->headers = $headers;

        return $this;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function setStatus(int $status): self
    {
        $this->status = $status;
        http_response_code($this->status);

        return $this;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    public function setBody(string|array|object $body): self
    {
        $body = $this->objectToArray($body);

        if (is_array($body)) {
            $body = json_encode($body);
        }

        $this->body = $body;

        return $this;
    }

    public function json(): self
    {
        header('Content-Type: application/json; charset=utf-8');

        return $this;
    }

    public function xml(): self
    {
        header('Content-Type: application/xml; charset=utf-8');

        return $this;
    }

    public function textHtml(): self
    {
        header('Content-Type: text/html; charset=utf-8');

        return $this;
    }

    public function textPlain(): self
    {
        header('Content-Type: text/plain; charset=utf-8');

        return $this;
    }

    public function setHeader(string $headerName, string $value): self
    {
        header($headerName . ': ' . $value);

        return $this;
    }

    private function objectToArray(mixed $object): mixed
    {
        if (!is_object($object) && !is_array($object)) {
            return $object;
        }

        return array_map(fn($object) => $this->objectToArray($object), (array) $object);
    }

    private function setContentType(): void
    {
        if ($this->request->contentTypeIsJson()) {
            $this->json();

            return;
        }

        if ($this->request->contentTypeIsXml()) {
            $this->xml();

            return;
        }

        if ($this->request->contentTypeIsHtml()) {
            $this->textHtml();

            return;
        }

        if ($this->request->contentTypeIsText()) {
            $this->textPlain();

            return;
        }

        $this->textHtml();
    }
}
