<?php

declare(strict_types=1);

namespace ToshY\BunnyNet\Model\Api\Core\ScopedApiKeys;

use ToshY\BunnyNet\Attributes\PathProperty;
use ToshY\BunnyNet\Enum\Header;
use ToshY\BunnyNet\Enum\Method;
use ToshY\BunnyNet\Model\ModelInterface;

class DeleteScopedApiKey implements ModelInterface
{
    /**
     * @param string $id
     */
    public function __construct(
        #[PathProperty]
        public readonly string $id,
    ) {
    }

    public function getMethod(): Method
    {
        return Method::DELETE;
    }

    public function getPath(): string
    {
        return 'apikey/scoped/%s';
    }

    public function getHeaders(): array
    {
        return [
            Header::ACCEPT_JSON,
        ];
    }
}
