<?php

return [
    'component_paths' => [
        resource_path('views/components'),
    ],

    // If true, generates multiple files in a directory (e.g. .cursor/rules/blade/forms.mdc)
    // If false, generates a single file (e.g. .cursor/rules/blade.mdc)
    'split_by_category' => true,

    // If true, injects a verification rule into the output rules
    'canary_test' => true,

    'enabled' => ['antigravity'],

    'generators' => [
        'cursor' => [
            'driver' => \DavidGut\BladeLLMSpecs\Generators\CursorGenerator::class,
            'output' => '.cursor/rules/blade',
        ],
        'antigravity' => [
            'driver' => \DavidGut\BladeLLMSpecs\Generators\AntigravityGenerator::class,
            'output' => '.agent/rules/blade',
        ],
    ],

    'class_whitelist' => [
        // Colors
        'bg-*',
        'text-*',
        'border-*',
        'ring-*',
        // Typography
        'font-*',
        'leading-*',
        'tracking-*',
        // Spacing & Sizing
        'w-*',
        'h-*',
        'min-w-*',
        'max-w-*',
        'p-*',
        'm-*',
        'gap-*',
        // Shape & Effects
        'rounded-*',
        'shadow-*',
        'opacity-*',
        'cursor-*',
        // Layout (optional, but often defines strict constraints)
        'flex',
        'grid',
        'hidden',
        'block',
        'inline-*',
    ],
];
