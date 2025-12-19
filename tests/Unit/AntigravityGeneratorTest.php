<?php

use DavidGut\BladeLLMSpecs\Generators\AntigravityGenerator;

it('generates antigravity rules with rich data', function () {
    $components = [
        'x-input' => [
            'name' => 'x-input',
            'props' => [
                'type' => ['name' => 'type', 'type' => 'string', 'default' => 'text'],
            ],
            'slots' => ['default'],
            'description' => 'A text input component',
            'classes' => '',
            'variants' => [],
            'category' => 'form',
            'usage' => '<x-input />'
        ]
    ];

    config(['blade-specs.split_by_category' => false]);
    $generator = new AntigravityGenerator();
    $output = $generator->generate($components);

    expect($output)->toContain('description: Blade Design System Rules for Antigravity');
    expect($output)->toContain('A text input component');
    expect($output)->toContain('`type` (string) (default: "text")');
});
