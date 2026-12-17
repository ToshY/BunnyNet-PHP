# AGENTS.md

## Project Overview

PHP client library for the [Bunny.net](https://bunny.net) API. Each API endpoint is a **model class** under `src/Model/Api/{ApiGroup}/{Category}/` — most are **auto-generated** from OpenAPI specs via `generator/`. The library is PSR-18 based; users supply their own HTTP client.

## Architecture

- **`BunnyHttpClient`** — single entry point; takes a `ModelInterface` model, extracts path/query/body/headers via PHP 8.1 attributes, builds a PSR-7 request, sends it.
- **Model classes** (`src/Model/Api/`) — one class per API endpoint. Implements `ModelInterface` and optionally `BodyModelInterface`/`QueryModelInterface`. Constructor properties use `#[PathProperty]`, `#[QueryProperty]`, `#[BodyProperty]`, `#[HeaderProperty]` attributes to tag parameter roles. Path placeholders use `sprintf` format (e.g. `pullzone/%d`).
- **Validation** — `BunnyValidator` delegates to strategy enums in `src/Enum/Validation/ModelValidationStrategy.php`. Validation maps in `src/Enum/Validation/Map/` are auto-generated.
- **Generator** (`generator/`) — reads external OpenAPI manifest (`API_SPEC_MANIFEST` env var), produces model classes and validation maps. Two-step: `generate-maps.php` then `generate-models.php`. Run via `task specs`.
- **Other services**: `BunnyTokenAuthentication` (URL token signing), `BunnyDynamicImageProcessor` (image optimization URL builder).

## Model Class Pattern

Every model follows this exact structure (see `src/Model/Api/Core/PullZone/GetPullZone.php`):

```php
class GetPullZone implements ModelInterface, QueryModelInterface
{
    public function __construct(
        #[PathProperty] public readonly int $id,      // path params in order
        #[QueryProperty] public readonly array $query = [],
    ) {}
    public function getMethod(): Method { return Method::GET; }
    public function getPath(): string { return 'pullzone/%d'; }  // sprintf placeholders
    public function getHeaders(): array { return [Header::ACCEPT_JSON]; }
    public function getQuery(): array { return [new AbstractParameter(...)]; }
}
```

**Do not hand-edit generated models** in `src/Model/Api/` or `src/Enum/Validation/Map/` — they will be overwritten by the generator.

## Development Environment

All tools run inside Docker via [Task](https://taskfile.dev) (see `Taskfile.yml`):

```shell
task composer:install   # Install dependencies
task contribute         # Run all checks (phpcs, phpstan, phpmd, phpunit)
task phpcs              # Code style (php-cs-fixer, dry-run)
task phpcs:fix          # Auto-fix code style
task phpstan            # Static analysis (level 6)
task phpmd              # Mess detector
task phpunit            # Unit tests (PHPUnit 10)
task rector             # Rector dry-run
task rector:fix         # Apply Rector fixes
task specs              # Regenerate models from OpenAPI specs (maps → models → maps)
```

Git pre-commit hooks run `phpcs`, `phpstan`, `phpmd`, and `phpunit` — enable via `task git:hooks`.

## Key Conventions

- **`declare(strict_types=1)`** in every PHP file.
- **Namespace**: `ToshY\BunnyNet\` maps to `src/`, `ToshY\BunnyNet\Tests\` to `tests/`, `ToshY\BunnyNet\Generator\` to `generator/`.
- **Named arguments** used consistently (e.g. `name:`, `type:`, `required:`).
- **Enums** for HTTP methods (`Method`), types (`Type`), MIME types (`MimeType`), headers (`Header`), endpoints (`Endpoint`), API groups (`Generator`).
- **PHPStan level 6** with `treatPhpDocTypesAsCertain: false`.
- **PHPMD** excludes `StaticAccess` rule from cleancode.
- **Rector** targets PHP 8.1–8.3 level sets, runs only on `src/`.
- Tests are in `tests/` mirroring `src/` structure. `ParameterValidatorTest` is the main test file.

## Generator Notes

### OpenAPI parser

The generator uses [`devizzent/cebe-php-openapi`](https://github.com/DEVizzent/cebe-php-openapi), a maintained fork of `cebe/php-openapi` (same `cebe\openapi\` namespace). Upstream `cebe/php-openapi` 1.8 is unmaintained, rejects OpenAPI 3.1 specs, and crashes on empty security requirements (`security: [{}]`, valid per OpenAPI 3.0.4; see [cebe/php-openapi#238](https://github.com/cebe/php-openapi/issues/238)). The fork has no `getRawSpecData()`: use typed properties (`$operation->operationId`, `$response->content`, ...) instead.

### Spec quirks the generator handles

Bunny's specs come from different teams/toolchains and differ in conventions (OpenAPI version, operationId style, property casing, content types). Quirks handled in `generator/`:

- **Invalid `securitySchemes` keys** (e.g. `Scoped API Key` in Core, Edge Scripting, Magic Containers): violates the Components Object key pattern `^[a-zA-Z0-9\.\-_]+$`. The validation error is ignored in `ModelGenerator::parseApiSpec()`, as security schemes are not used by the generator. Remove the filter once Bunny fixes the specs.
- **OpenAPI 3.1 nullable types** (`type: ["string", "null"]`, Database API): reduced to the non-null type in `ModelMethodHelper::getEffectiveSchema()`.
- **`application/problem+json` error responses** ([RFC 9457](https://www.rfc-editor.org/rfc/rfc9457), Database API): skipped when determining the `Accept` header, which is based on the success response. Bunny returns problem details for errors regardless of the `Accept` header, so no `Accept` support for it is needed.
- **snake_case path parameters** (`db_id`, Database API): converted to camelCase property names (`$dbId`) for PHPMD; `getPath()` placeholders still match the original name.
- **Operations without `operationId`** (Edge Storage, Origin Errors, some Magic Containers): class name falls back on the summary/description.

### Adding a new API group

1. Add a case to `src/Enum/Generator.php` and the base URL to `src/Enum/Endpoint.php` (include a path prefix if the spec's `servers` URL has one, e.g. `api.bunny.net/mc`, `api.bunny.net/database`).
2. Add a `str_contains($fileName, '<slug>')` match arm in both `generator/Command/generate-maps.php` and `generator/Command/generate-models.php`; unknown manifest entries throw and break `task specs`.
3. Run the generator, then register the new `src/Enum/Validation/Map/<Group>.php` in `ModelValidationStrategy::all()`, otherwise its models are not validated. (Known gap: `MagicContainers` and `OriginErrors` are currently not registered.)
4. Add `docs/<group>-api.md` and a `nav` entry in `zensical.toml`.

### Regenerating a single API

`API_SPEC_MANIFEST` is read with `file_get_contents()`, so a filtered manifest can be passed as a `data://` URI to regenerate one API without pulling in upstream changes for the others:

```shell
M="data://text/plain;base64,$(curl -s https://toshy.github.io/bunnynet-openapi-specification/manifest.json \
  | jq -c '[.[] | select(.fileName=="database-api.json")]' | base64 -w0)"
for s in generate-maps.php "generate-models.php --log" generate-maps.php; do
  API_SPEC_MANIFEST="$M" docker compose run --rm -T php php /app/generator/Command/$s
done
```

To verify that a generator or dependency change does not alter existing models, run the full generator twice (before/after the change) on copies of the repo against the same local spec snapshot (`fileUrl` pointing to local files) and diff `src/Model`, `src/Enum/Validation/Map` and `generator/Map`.

## Documentation

Docs live in `docs/` and are built with [Zensical](https://zensical.org/). Published at [toshy.github.io/BunnyNet-PHP](https://toshy.github.io/BunnyNet-PHP).

```shell
task docs             # Build static site to site/
task docs:live        # Dev server on port 8001 (override with p=PORT)
```

- **`zensical.toml`** — site config, nav tree, theme/extensions. The `nav` array defines page order; update it when adding pages.
- Each API group has one doc page (e.g. `docs/core-api.md`, `docs/stream-api.md`) containing setup + usage examples for every endpoint in that group.
- Doc pages show usage via `$bunnyHttpClient->request(new ModelClass(...))` snippets — one per endpoint, matching the model classes in `src/Model/Api/`.
- Undocumented/deprecated endpoints use `??? warning "Undocumented endpoint"` admonitions.
- Non-API tools (`BunnyImageProcessor`, `BunnyTokenAuthentication`) each have a standalone page under `docs/`.
- Automated generator PRs (label `OpenAPI` + `automated`) include a manual task: _"Add/Update documentation examples (when needed)"_ — new or changed models may need corresponding doc snippets added.
- **Bunny.net docs URL index**: the canonical list of all `docs.bunny.net/api-reference/...` page slugs is published at [`https://docs.bunny.net/llms.txt`](https://docs.bunny.net/llms.txt). When adding or verifying links in doc pages, cross-check the exact slug against this index — Bunny uses long descriptive slugs (e.g. `get-the-overage-breakdown-for-the-specified-shield-zone-for-a-given-month-segmented-by-billing-plan-changes`) rather than short ones, so guessing slugs from endpoint names is unreliable.
- **Bunny.net docs source repository (fallback)**: if a slug is missing or ambiguous in `llms.txt`, the documentation source lives at [`https://github.com/BunnyWay/documentation`](https://github.com/BunnyWay/documentation) — browse or search that repo to find the underlying Markdown page and confirm the correct slug/path.

## File Organization

| Path                                                                                 | Purpose                                            |
|--------------------------------------------------------------------------------------|----------------------------------------------------|
| `src/Model/Api/{Core,Stream,Shield,EdgeStorage,EdgeScripting,OriginErrors,Logging,MagicContainers,Database}/` | Auto-generated endpoint models |
| `src/Enum/Validation/Map/`                                                           | Auto-generated validation strategy maps            |
| `src/Attributes/`                                                                    | PHP 8.1 attributes for model property roles        |
| `src/Validation/Strategy/`                                                           | Body/Query validation strategies (Strict/Lax/None) |
| `generator/Map/`                                                                     | Intermediate mapping files from OpenAPI specs      |
| `generator/Generator/`                                                               | `ModelGenerator` and `MapGenerator` classes        |
| `generator/Enum/EndpointEdgeCases.php`                                               | Edge cases the generator handles specially         |

