<?php

namespace App\Core;

use App\Core\Enum\HeaderContentTypeEnum;
use App\Core\Enum\HttpMethod;
use App\Core\Interface\IRequest;

class Request implements IRequest
{
    private string $path;
    private string $method;
    private array $query;
    private array $headers;
    private array $body = [];
    private array $files = [];
    private array $pathParameters = [];

    public function __construct()
    {
        $this->path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->query = $_GET;
        $this->headers = getallheaders();
        $this->setBody();
        $this->setFiles();
    }

    private function setFiles(): void
    {
        $this->files = $_FILES;
    }

    private function setBody(): void
    {
        if (
            $this->method === HttpMethod::POST->value
            && (
                $this->headers['Content-Type'] === HeaderContentTypeEnum::X_WWW_FORM_URLENCODED->value
                || $this->headers['Content-Type'] === HeaderContentTypeEnum::MULTIPART_FORM_DATA->value
            )
        ) {
            $this->body = $_POST;

            return;
        }

        $body = file_get_contents('php://input');

        if ($body === false) {
            return;
        }

        if ($this->contentTypeIsJson()) {
            $body = json_decode($body, true);

            if ($body === null) {
                return;
            }

            $this->body = $body;

            return;
        }

        parse_str($body, $this->body);
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function setPath(string $path): void
    {
        $this->path = $path;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function setMethod(string $method): void
    {
        $this->method = $method;
    }

    public function getQuery(): array
    {
        return $this->query;
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function getBody(): array
    {
        return $this->body;
    }

    public function getFiles(): array
    {
        return $this->files;
    }

    public function getPathParameters(): array
    {
        return $this->pathParameters;
    }

    public function setPathParameters(array $pathParameters): void
    {
        $this->pathParameters = $pathParameters;
    }

    public function contentTypeIsJson(): bool
    {
        return $this->headers['Content-Type'] === HeaderContentTypeEnum::JSON->value;
    }

    public function contentTypeIsXml(): bool
    {
        return $this->headers['Content-Type'] === HeaderContentTypeEnum::XML->value;
    }

    public function contentTypeIsHtml(): bool
    {
        return $this->headers['Content-Type'] === HeaderContentTypeEnum::HTML->value;
    }

    public function contentTypeIsText(): bool
    {
        return $this->headers['Content-Type'] === HeaderContentTypeEnum::TEXT->value;
    }
}
