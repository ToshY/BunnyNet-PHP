# Database API

The Database API provides a RESTful interface for managing Bunny Database instances — creating, configuring and deleting databases, generating access tokens, and retrieving usage statistics and live metrics.

## Setup

```php
<?php

require 'vendor/autoload.php';

use ToshY\BunnyNet\BunnyHttpClient;
use ToshY\BunnyNet\Enum\Endpoint;

$bunnyHttpClient = new BunnyHttpClient(
    client: new \Symfony\Component\HttpClient\Psr18Client(),
    // Provide the account API key.
    apiKey: '2cebf4f8-4bff-429f-86f6-bce2c2163d7e89fb0a86-a1b2-463c-a142-11eba8811989',
    baseUrl: Endpoint::DATABASE
);
```

## Usage

### Configuration

#### [List Configuration](https://docs.bunny.net/api-reference/database/configuration/list)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Configuration\ListConfigV3()
);
```

#### [Get Optimal Configuration](https://docs.bunny.net/api-reference/database/configuration/optimal)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Configuration\GetOptimalConfigV3(
        query: [
            'cdnServerToken' => 'header-groupzone-serverid',
        ],
    )
);
```

#### [Get Optimal Single Region Configuration](https://docs.bunny.net/api-reference/database/configuration/optimal-single-region)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Configuration\GetOptimalSingleRegionConfigV3(
        query: [
            'cdnServerToken' => 'header-groupzone-serverid',
        ],
    )
);
```

#### [Get Limits](https://docs.bunny.net/api-reference/database/configuration/get-limits)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Configuration\GetLimitsV3()
);
```

### Live Metrics

#### [Get Live Metrics of Databases](https://docs.bunny.net/api-reference/database/live-metrics/live-metrics-of-databases)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\LiveMetrics\GetLiveDatabasesMetricsV3(
        body: [
            'DbIds' => [
                'db_01JF8Z3K4M5N6P7Q8R9S0T1V2W',
            ],
        ],
    )
);
```

### Database

#### [List Databases](https://docs.bunny.net/api-reference/database/database/list)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Database\ListDatabasesV3(
        query: [
            'search' => 'my-db',
            'page' => 1,
            'perPage' => 50,
        ],
    )
);
```

#### [Create Database](https://docs.bunny.net/api-reference/database/database/create)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Database\CreateDatabaseV3(
        body: [
            'Name' => 'my-db',
            'StorageRegion' => 'eu-west-1',
            'PrimaryRegions' => ['DE'],
            'ReplicasRegions' => ['NY', 'SG'],
        ],
    )
);
```

#### [Get Database](https://docs.bunny.net/api-reference/database/database/read)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Database\GetDatabaseV3(
        dbId: 'db_01JF8Z3K4M5N6P7Q8R9S0T1V2W',
    )
);
```

#### [Delete Database](https://docs.bunny.net/api-reference/database/database/delete-database)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Database\DeleteDatabaseV3(
        dbId: 'db_01JF8Z3K4M5N6P7Q8R9S0T1V2W',
    )
);
```

#### [Update Database](https://docs.bunny.net/api-reference/database/database/update)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Database\UpdateDatabaseV3(
        dbId: 'db_01JF8Z3K4M5N6P7Q8R9S0T1V2W',
        body: [
            'PrimaryRegions' => ['DE'],
            'ReplicasRegions' => ['NY', 'SG', 'SYD'],
        ],
    )
);
```

#### [Get Database Aggregated Usage](https://docs.bunny.net/api-reference/database/database/aggregated-usage)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Database\GetDatabaseUsageV3(
        dbId: 'db_01JF8Z3K4M5N6P7Q8R9S0T1V2W',
        query: [
            'from' => (new \DateTime('-7 days'))->format(\DateTimeInterface::RFC3339),
            'to' => (new \DateTime())->format(\DateTimeInterface::RFC3339),
        ],
    )
);
```

#### [Get Active Databases Usage](https://docs.bunny.net/api-reference/database/database/active-stats)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Database\GetActiveDatabasesUsageV3()
);
```

#### [Get Database Statistics](https://docs.bunny.net/api-reference/database/database/statistics)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Database\GetDatabaseStatisticsV3(
        dbId: 'db_01JF8Z3K4M5N6P7Q8R9S0T1V2W',
        query: [
            'from' => (new \DateTime('-7 days'))->format(\DateTimeInterface::RFC3339),
            'to' => (new \DateTime())->format(\DateTimeInterface::RFC3339),
        ],
    )
);
```

#### [Generate Database Token](https://docs.bunny.net/api-reference/database/database/generate-token)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Database\GenerateDatabaseTokenV3(
        dbId: 'db_01JF8Z3K4M5N6P7Q8R9S0T1V2W',
        body: [
            'Authorization' => 'read-only',
            'ExpiresAt' => (new \DateTime('+30 days'))->format(\DateTimeInterface::RFC3339),
        ],
    )
);
```

#### [Revoke Database Tokens](https://docs.bunny.net/api-reference/database/database/invalidate-tokens)

```php
$bunnyHttpClient->request(
    new \ToshY\BunnyNet\Model\Api\Database\Database\RevokeDatabaseTokensV3(
        dbId: 'db_01JF8Z3K4M5N6P7Q8R9S0T1V2W',
    )
);
```

## Reference

* [Database API](https://docs.bunny.net/api-reference/database/index)
