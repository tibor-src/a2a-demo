<?php

declare(strict_types=1);

use App\A2A\PromptParser;

it('defaults the target language to Spanish', function (): void {
    $parsed = PromptParser::parse('Laravel is a PHP framework for web artisans.');

    expect($parsed->text)->toBe('Laravel is a PHP framework for web artisans.')
        ->and($parsed->language)->toBe('Spanish');
});

it('reads the language from into/in/to phrases', function (): void {
    $parsed = PromptParser::parse('Summarize then translate into French: The rain in Spain.');

    expect($parsed->language)->toBe('French')
        ->and($parsed->text)->toBe('The rain in Spain.');
});

it('reads an explicit language key', function (): void {
    $parsed = PromptParser::parse("language: German\nHerd serves two HTTPS hosts.");

    expect($parsed->language)->toBe('German')
        ->and($parsed->text)->toContain('Herd serves two HTTPS hosts.');
});

it('keeps the original prompt when stripping leaves it empty', function (): void {
    $parsed = PromptParser::parse('Summarize then translate into Spanish:');

    expect($parsed->text)->toBe('Summarize then translate into Spanish:')
        ->and($parsed->language)->toBe('Spanish');
});
