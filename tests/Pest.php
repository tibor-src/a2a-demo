<?php

declare(strict_types=1);

use App\A2A\DemoAi;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->in('Feature');

function a2aDemoMissingLiveProviderKey(): bool
{
    return DemoAi::missingLiveKey();
}

function a2aDemoLiveSkipReason(): string
{
    $provider = getenv('AI_DEFAULT_PROVIDER');
    $provider = is_string($provider) && $provider !== '' ? $provider : 'openrouter';

    $env = $provider === 'openai' ? 'OPENAI_API_KEY' : 'OPENROUTER_API_KEY';

    return "Set {$env} to run the live HTTPS group.";
}

function a2aDemoHttpsUrl(string $key, string $default): string
{
    $value = config($key, $default);

    return is_string($value) && $value !== '' ? $value : $default;
}
