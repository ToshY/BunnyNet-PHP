<?php

declare(strict_types=1);

namespace ToshY\BunnyNet\Enum\Validation\Map;

use ToshY\BunnyNet\Enum\Validation\ModelValidationStrategy;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Code\GetCode;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Code\SetCode;
use ToshY\BunnyNet\Model\Api\EdgeScripting\EdgeScript\AddEdgeScript;
use ToshY\BunnyNet\Model\Api\EdgeScripting\EdgeScript\DeleteEdgeScript;
use ToshY\BunnyNet\Model\Api\EdgeScripting\EdgeScript\Disconnect;
use ToshY\BunnyNet\Model\Api\EdgeScripting\EdgeScript\GetEdgeScript;
use ToshY\BunnyNet\Model\Api\EdgeScripting\EdgeScript\GetEdgeScriptStatistics;
use ToshY\BunnyNet\Model\Api\EdgeScripting\EdgeScript\ListEdgeScripts;
use ToshY\BunnyNet\Model\Api\EdgeScripting\EdgeScript\RotateDeploymentKey;
use ToshY\BunnyNet\Model\Api\EdgeScripting\EdgeScript\UpdateEdgeScript;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Logs\ListByDate;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Logs\ListEdgeScriptLogs;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Release\GetActiveReleases;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Release\GetReleases;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Release\PublishRelease;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Release\PublishReleaseByUuid;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Secret\AddSecret;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Secret\DeleteSecret;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Secret\ListSecrets;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Secret\UpdateSecret;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Secret\UpsertSecret;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Variable\AddVariable;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Variable\DeleteVariable;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Variable\GetVariable;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Variable\UpdateVariable;
use ToshY\BunnyNet\Model\Api\EdgeScripting\Variable\UpsertVariable;

final class EdgeScripting
{
    /** @var array<class-string,ModelValidationStrategy> $map */
    public static array $map = [
        GetCode::class => ModelValidationStrategy::NONE,
        SetCode::class => ModelValidationStrategy::STRICT_BODY,
        GetEdgeScript::class => ModelValidationStrategy::NONE,
        UpdateEdgeScript::class => ModelValidationStrategy::STRICT_BODY,
        DeleteEdgeScript::class => ModelValidationStrategy::STRICT_QUERY,
        Disconnect::class => ModelValidationStrategy::NONE,
        GetEdgeScriptStatistics::class => ModelValidationStrategy::STRICT_QUERY,
        ListEdgeScripts::class => ModelValidationStrategy::STRICT_QUERY,
        AddEdgeScript::class => ModelValidationStrategy::STRICT_BODY,
        RotateDeploymentKey::class => ModelValidationStrategy::NONE,
        AddVariable::class => ModelValidationStrategy::STRICT_BODY,
        GetVariable::class => ModelValidationStrategy::NONE,
        UpdateVariable::class => ModelValidationStrategy::STRICT_BODY,
        DeleteVariable::class => ModelValidationStrategy::NONE,
        UpsertVariable::class => ModelValidationStrategy::STRICT_BODY,
        ListSecrets::class => ModelValidationStrategy::NONE,
        UpsertSecret::class => ModelValidationStrategy::STRICT_BODY,
        AddSecret::class => ModelValidationStrategy::STRICT_BODY,
        UpdateSecret::class => ModelValidationStrategy::STRICT_BODY,
        DeleteSecret::class => ModelValidationStrategy::NONE,
        GetActiveReleases::class => ModelValidationStrategy::NONE,
        GetReleases::class => ModelValidationStrategy::STRICT_QUERY,
        PublishRelease::class => ModelValidationStrategy::STRICT_BODY,
        PublishReleaseByUuid::class => ModelValidationStrategy::STRICT_BODY,
        ListEdgeScriptLogs::class => ModelValidationStrategy::STRICT_QUERY,
        ListByDate::class => ModelValidationStrategy::STRICT_QUERY,
    ];
}
