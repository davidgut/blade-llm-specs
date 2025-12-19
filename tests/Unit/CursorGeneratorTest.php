<?php

use DavidGut\BladeLLMSpecs\Generators\CursorGenerator;

it('generates cursor markdown rules with rich data', function () {
    $components = [
        'x-input' => [
            'name' => 'x-input',
            'props' => [
                'type' => ['name' => 'type', 'type' => 'string', 'default' => 'text'],
                'label' => ['name' => 'label', 'type' => 'string', 'default' => null]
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
    $generator = new CursorGenerator();
    $output = $generator->generate($components);

    expect($output)->toContain('# Blade Design System Rules');
    expect($output)->toContain('## Form');
    expect($output)->toContain('### x-input');
    expect($output)->toContain('A text input component');
    expect($output)->toContain('`type` : `string` = "text"');
});
