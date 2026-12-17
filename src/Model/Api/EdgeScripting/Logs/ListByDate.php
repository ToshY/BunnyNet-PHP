<?php

declare(strict_types=1);

namespace ToshY\BunnyNet\Model\Api\EdgeScripting\Logs;

use ToshY\BunnyNet\Attributes\PathProperty;
use ToshY\BunnyNet\Attributes\QueryProperty;
use ToshY\BunnyNet\Enum\Header;
use ToshY\BunnyNet\Enum\Method;
use ToshY\BunnyNet\Enum\Type;
use ToshY\BunnyNet\Model\AbstractParameter;
use ToshY\BunnyNet\Model\ModelInterface;
use ToshY\BunnyNet\Model\QueryModelInterface;

class ListByDate implements ModelInterface, QueryModelInterface
{
    /**
     * @param int $scriptId
     * @param string $date
     * @param array<string,mixed> $query
     */
    public function __construct(
        #[PathProperty]
        public readonly int $scriptId,
        #[PathProperty]
        public readonly string $date,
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
        return '%d/%s';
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
            new AbstractParameter(name: 'logsToReturn', type: Type::INT_TYPE),
            new AbstractParameter(name: 'order', type: Type::STRING_TYPE),
            new AbstractParameter(name: 'filterByDate', type: Type::BOOLEAN_TYPE),
            new AbstractParameter(name: 'type', type: Type::STRING_TYPE),
            new AbstractParameter(name: 'ServerZone', type: Type::STRING_TYPE),
            new AbstractParameter(name: 'Type', type: Type::STRING_TYPE),
            new AbstractParameter(name: 'Level', type: Type::STRING_TYPE),
        ];
    }
}
