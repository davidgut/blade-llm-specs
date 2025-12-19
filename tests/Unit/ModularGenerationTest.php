<?php

use DavidGut\BladeLLMSpecs\Generators\CursorGenerator;
use DavidGut\BladeLLMSpecs\Services\ComponentAnalyzer;

it('generates multiple files when split_by_category is enabled', function () {
    config(['blade-specs.split_by_category' => true]);

    $components = [
        'x-form.input' => [
            'name' => 'x-form.input',
            'props' => [],
            'classes' => '',
            'category' => 'form',
            'variants' => [],
            'slots' => [],
            'usage' => '<x-form.input />'
        ],
        'x-button' => [
            'name' => 'x-button',
            'props' => [],
            'classes' => '',
            'category' => 'general',
            'variants' => [],
            'slots' => [],
            'usage' => '<x-button />'
        ]
    ];

    $generator = new CursorGenerator();
    $result = $generator->generate($components);

    expect($result)->toBeArray();
    expect($result)->toHaveKeys(['form.mdc', 'general.mdc']);

    expect($result['form.mdc'])->toContain('globs: *.blade.php');
    expect($result['form.mdc'])->toContain('# Form Rules');
    expect($result['form.mdc'])->toContain('x-form.input');

    expect($result['general.mdc'])->toContain('# General Rules');
    expect($result['general.mdc'])->toContain('x-button');
});

it('generates single file when split_by_category is disabled', function () {
    config(['blade-specs.split_by_category' => false]);

    $components = [
        'x-form.input' => [
            'name' => 'x-form.input',
            'props' => [],
            'classes' => '',
            'category' => 'form',
            'variants' => [],
            'slots' => [],
            'usage' => '<x-form.input />'
        ]
    ];

    $generator = new CursorGenerator();
    $result = $generator->generate($components);

    expect($result)->toBeString();
    expect($result)->toContain('# Blade Design System Rules');
});
