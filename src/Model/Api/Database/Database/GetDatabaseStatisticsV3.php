<?php

declare(strict_types=1);

namespace ToshY\BunnyNet\Model\Api\Database\Database;

use ToshY\BunnyNet\Attributes\PathProperty;
use ToshY\BunnyNet\Attributes\QueryProperty;
use ToshY\BunnyNet\Enum\Header;
use ToshY\BunnyNet\Enum\Method;
use ToshY\BunnyNet\Enum\Type;
use ToshY\BunnyNet\Model\AbstractParameter;
use ToshY\BunnyNet\Model\ModelInterface;
use ToshY\BunnyNet\Model\QueryModelInterface;

class GetDatabaseStatisticsV3 implements ModelInterface, QueryModelInterface
{
    /**
     * @param string $dbId
     * @param array<string,mixed> $query
     */
    public function __construct(
        #[PathProperty]
        public readonly string $dbId,
        #[QueryProperty]
        public readonly array $query = [],
    ) {
    }

    public function getMethod(): Method
    {
        return Method::GET;
    }

    public function getPath(): string
    {
        return 'v3/databases/%s/statistics';
    }

    public function getHeaders(): array
    {
        return [
            Header::ACCEPT_JSON,
        ];
    }

    public function getQuery(): array
    {
        return [
            new AbstractParameter(name: 'from', type: Type::STRING_TYPE, required: true),
            new AbstractParameter(name: 'to', type: Type::STRING_TYPE, required: true),
        ];
    }
}
