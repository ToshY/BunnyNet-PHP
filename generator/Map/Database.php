<?php

declare(strict_types=1);

namespace ToshY\BunnyNet\Generator\Map;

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

/**
 * @internal
 */
final class Database
{
    /** @var array<string,array<string,class-string|null>> $endpoints */
    public static array $endpoints = [
        '/v3/config' => [
            'get' => ListConfigV3::class,
        ],
        '/v3/config/optimal' => [
            'get' => GetOptimalConfigV3::class,
        ],
        '/v3/config/optimal_single' => [
            'get' => GetOptimalSingleRegionConfigV3::class,
        ],
        '/v3/config/limits' => [
            'get' => GetLimitsV3::class,
        ],
        '/v3/live/live_db' => [
            'post' => GetLiveDatabasesMetricsV3::class,
        ],
        '/v3/databases' => [
            'get' => ListDatabasesV3::class,
            'post' => CreateDatabaseV3::class,
        ],
        '/v3/databases/{db_id}' => [
            'get' => GetDatabaseV3::class,
            'delete' => DeleteDatabaseV3::class,
            'patch' => UpdateDatabaseV3::class,
        ],
        '/v3/databases/{db_id}/usage' => [
            'get' => GetDatabaseUsageV3::class,
        ],
        '/v3/databases/active_usage' => [
            'get' => GetActiveDatabasesUsageV3::class,
        ],
        '/v3/databases/{db_id}/statistics' => [
            'get' => GetDatabaseStatisticsV3::class,
        ],
        '/v3/databases/{db_id}/auth/generate' => [
            'put' => GenerateDatabaseTokenV3::class,
        ],
        '/v3/databases/{db_id}/auth/revoke' => [
            'post' => RevokeDatabaseTokensV3::class,
        ],
    ];
}
