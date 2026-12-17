<?php

declare(strict_types=1);

namespace ToshY\BunnyNet\Model\Api\Core\ScopedApiKeys;

use ToshY\BunnyNet\Attributes\BodyProperty;
use ToshY\BunnyNet\Attributes\PathProperty;
use ToshY\BunnyNet\Enum\Header;
use ToshY\BunnyNet\Enum\Method;
use ToshY\BunnyNet\Enum\Type;
use ToshY\BunnyNet\Model\AbstractParameter;
use ToshY\BunnyNet\Model\BodyModelInterface;
use ToshY\BunnyNet\Model\ModelInterface;

class CopyScopedApiKey implements ModelInterface, BodyModelInterface
{
    /**
     * @param string $id
     * @param array<string,mixed> $body
     */
    public function __construct(
        #[PathProperty]
        public readonly string $id,
        #[BodyProperty]
        public readonly array $body = [],
    ) {
    }

    public function getMethod(): Method
    {
        return Method::POST;
    }

    public function getPath(): string
    {
        return 'apikey/scoped/%s/copy';
    }

    public function getHeaders(): array
    {
        return [
            Header::ACCEPT_JSON,
            Header::CONTENT_TYPE_JSON,
        ];
    }

    public function getBody(): array
    {
        return [
            new AbstractParameter(name: 'Name', type: Type::STRING_TYPE, required: true),
            new AbstractParameter(name: 'Description', type: Type::STRING_TYPE),
            new AbstractParameter(name: 'ValidIps', type: Type::ARRAY_TYPE, children: [
                new AbstractParameter(name: null, type: Type::STRING_TYPE),
            ]),
            new AbstractParameter(name: 'Expiry', type: Type::STRING_TYPE),
            new AbstractParameter(name: 'Permissions', type: Type::ARRAY_TYPE, children: [
                new AbstractParameter(name: null, type: Type::STRING_TYPE),
            ]),
            new AbstractParameter(name: 'Resources', type: Type::OBJECT_TYPE, children: [
                new AbstractParameter(name: null, type: Type::ARRAY_TYPE, children: [
                    new AbstractParameter(name: null, type: Type::STRING_TYPE),
                ]),
            ]),
            new AbstractParameter(name: 'GlobalAllow', type: Type::BOOLEAN_TYPE),
        ];
    }
}
