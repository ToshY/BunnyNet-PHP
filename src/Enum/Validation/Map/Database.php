<?php

declare(strict_types=1);

namespace ToshY\BunnyNet\Enum\Validation\Map;

use ToshY\BunnyNet\Enum\Validation\ModelValidationStrategy;
use ToshY\BunnyNet\Model\Api\Database\Configuration\GetLimitsV3;
use ToshY\BunnyNet\Model\Api\Database\Configuration\GetOptimalConfigV3;
use ToshY\BunnyNet\Model\Api\Database\Configuration\GetOptimalSingleRegionConfigV3;
use ToshY\BunnyNet\Model\Api\Database\Configuration\ListConfigV3;
use ToshY\BunnyNet\Model\Api\Database\Database\CreateDatabaseV3;
use ToshY\BunnyNet\Model\Api\Database\Database\DeleteDatabaseV3;
use ToshY\BunnyNet\Model\Api\Database\Database\GenerateDatabaseTokenV3;
use ToshY\BunnyNet\Model\Api\Database\Database\GetActiveDatabasesUsageV3;
use ToshY\BunnyNet\Model\Api\Database\Database\GetDatabaseStatisticsV3;
use ToshY\BunnyNet\Model\Api\Database\Database\GetDatabaseUsageV3;
use ToshY\BunnyNet\Model\Api\Database\Database\GetDatabaseV3;
use ToshY\BunnyNet\Model\Api\Database\Database\ListDatabasesV3;
use ToshY\BunnyNet\Model\Api\Database\Database\RevokeDatabaseTokensV3;
use ToshY\BunnyNet\Model\Api\Database\Database\UpdateDatabaseV3;
use ToshY\BunnyNet\Model\Api\Database\LiveMetrics\GetLiveDatabasesMetricsV3;

final class Database
{
    /** @var array<class-string,ModelValidationStrategy> $map */
    public static array $map = [
        ListConfigV3::class => ModelValidationStrategy::NONE,
        GetOptimalConfigV3::class => ModelValidationStrategy::STRICT_QUERY,
        GetOptimalSingleRegionConfigV3::class => ModelValidationStrategy::STRICT_QUERY,
        GetLimitsV3::class => ModelValidationStrategy::NONE,
        GetLiveDatabasesMetricsV3::class => ModelValidationStrategy::STRICT_BODY,
        ListDatabasesV3::class => ModelValidationStrategy::STRICT_QUERY,
        CreateDatabaseV3::class => ModelValidationStrategy::STRICT_BODY,
        GetDatabaseV3::class => ModelValidationStrategy::NONE,
        DeleteDatabaseV3::class => ModelValidationStrategy::NONE,
        UpdateDatabaseV3::class => ModelValidationStrategy::STRICT_BODY,
        GetDatabaseUsageV3::class => ModelValidationStrategy::STRICT_QUERY,
        GetActiveDatabasesUsageV3::class => ModelValidationStrategy::NONE,
        GetDatabaseStatisticsV3::class => ModelValidationStrategy::STRICT_QUERY,
        GenerateDatabaseTokenV3::class => ModelValidationStrategy::STRICT_BODY,
        RevokeDatabaseTokensV3::class => ModelValidationStrategy::NONE,
    ];
}
