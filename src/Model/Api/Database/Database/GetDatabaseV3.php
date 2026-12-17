<?php

declare(strict_types=1);

namespace ToshY\BunnyNet\Model\Api\Database\Database;

use ToshY\BunnyNet\Attributes\PathProperty;
use ToshY\BunnyNet\Enum\Header;
use ToshY\BunnyNet\Enum\Method;
use ToshY\BunnyNet\Model\ModelInterface;

class GetDatabaseV3 implements ModelInterface
{
    /**
     * @param string $dbId
     */
    public function __construct(
        #[PathProperty]
        public readonly string $dbId,
    ) {
    }

    public function getMethod(): Method
    {
        return Method::GET;
    }

    public function getPath(): string
    {
        return 'v3/databases/%s';
    }

    public function getHeaders(): array
    {
        return [
            Header::ACCEPT_JSON,
        ];
    }
}
