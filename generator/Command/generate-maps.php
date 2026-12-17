<?php

declare(strict_types=1);

use ToshY\BunnyNet\Generator\Enum\EndpointEdgeCases;
use ToshY\BunnyNet\Generator\Generator\MapGenerator;
use ToshY\BunnyNet\Generator\Utils\FileUtils;

require_once __DIR__ . '/../../vendor/autoload.php';

$apiSpecManifest = getenv('API_SPEC_MANIFEST');
$modelInputDirectory = __DIR__ . '/../../src/Model/Api';
$outputDirectory = __DIR__ . '/../Map';

$file = FileUtils::getFile($apiSpecManifest);
if ($file === false) {
    throw new RuntimeException(
        sprintf(
            'Unable to load API spec file `%s`.',
            $apiSpecManifest,
        ),
    );
}
$manifests = FileUtils::jsonDecode($file);

$data = [];
foreach ($manifests as $file) {
    $fileName = strtolower($file['fileName']);
    $key = match (true) {
        str_contains($fileName, 'core-api') => \ToshY\BunnyNet\Enum\Generator::CORE->value,
        str_contains($fileName, 'edge-scripting') => \ToshY\BunnyNet\Enum\Generator::EDGE_SCRIPTING->value,
        str_contains($fileName, 'edge-storage') => \ToshY\BunnyNet\Enum\Generator::EDGE_STORAGE->value,
        str_contains($fileName, 'stream-api') => \ToshY\BunnyNet\Enum\Generator::STREAM->value,
        str_contains($fileName, 'shield-api') => \ToshY\BunnyNet\Enum\Generator::SHIELD->value,
        str_contains($fileName, 'origin-errors') => \ToshY\BunnyNet\Enum\Generator::ORIGIN_ERRORS->value,
        str_contains($fileName, 'magic-containers') => \ToshY\BunnyNet\Enum\Generator::MAGIC_CONTAINERS->value,
        str_contains($fileName, 'database-api') => \ToshY\BunnyNet\Enum\Generator::DATABASE->value,
        default => throw new RuntimeException(
            sprintf(
                'Unknown API type with file name: `%s`',
                $fileName,
            ),
        ),
    };

    $ignoreEndpoints = match ($key) {
        \ToshY\BunnyNet\Enum\Generator::CORE->value => [
            /* Changed to EdgeScripting */
            '/compute/script',
            '/compute/script/{id}',
            '/compute/script/{id}/code',
            '/compute/script/{id}/releases',
            '/compute/script/{id}/publish',
            '/compute/script/{id}/publish/{uuid}',
            '/compute/script/{id}/variables/add',
            '/compute/script/{id}/variables/{variableId}',
        ],
        default => [],
    };

    // Endpoints that are still available to use but no longer in the OpenAPI specs
    $keepUndocumentedEndpoints = match ($key) {
        \ToshY\BunnyNet\Enum\Generator::CORE->value => EndpointEdgeCases::CORE_API_UNDOCUMENTED_IN_OPEN_API_SPECS,
        default => [],
    };

    $data[$key] = [
        'apiSpecPath' => $file['fileUrl'],
        'modelDirectory' => $modelInputDirectory . '/' . $key,
        'mappingClassName' => $key,
        'outputDirectory' => $outputDirectory,
        'ignoreEndpoints' => $ignoreEndpoints,
        'keepUndocumentedEndpoints' => $keepUndocumentedEndpoints,
    ];
}

foreach ($data as $namespace => $config) {
    $generator = new MapGenerator(
        $config['apiSpecPath'],
        $config['outputDirectory'],
        $config['mappingClassName'],
        $config['modelDirectory'],
        $config['ignoreEndpoints'],
        $config['keepUndocumentedEndpoints'],
    );
    $generator->generate();

    echo "[$namespace] Mapping class generated successfully" . PHP_EOL;
}

// Autofix with php-cs-fixer
shell_exec('php vendor/bin/php-cs-fixer --quiet fix ' . realpath($outputDirectory));
