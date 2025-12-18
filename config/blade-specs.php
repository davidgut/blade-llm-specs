<?php

return [
    'component_paths' => [
        resource_path('views/components'),
    ],

    'enabled' => ['cursor'],

    'generators' => [
        'cursor' => [
            'driver' => \DavidGut\BladeLLMSpecs\Generators\CursorGenerator::class,
            'output' => '.cursor/rules/blade.md',
        ],
        'antigravity' => [
            'driver' => \DavidGut\BladeLLMSpecs\Generators\AntigravityGenerator::class,
            'output' => '.agent/rules/blade.md',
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

    // Categories are now determined by directory structure
    // e.g. components/form/input.blade.php -> 'form' category
    // components/button.blade.php -> 'general' category
];
