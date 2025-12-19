<?php

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;

it('generates rules for all generators', function () {
    // Setup temporary output paths
    $tempDir = __DIR__ . '/../../temp_output';
    if (!is_dir($tempDir))
        mkdir($tempDir);

    $cursorPath = $tempDir . '/cursor.mdc';
    $antigravityPath = $tempDir . '/antigravity.mdc';

    // Mock config
    Config::set('blade-specs.generators', [
        'cursor' => [
            'driver' => \DavidGut\BladeLLMSpecs\Generators\CursorGenerator::class,
            'output' => $cursorPath,
        ],
        'antigravity' => [
            'driver' => \DavidGut\BladeLLMSpecs\Generators\AntigravityGenerator::class,
            'output' => $antigravityPath,
        ],
    ]);
    Config::set('blade-specs.component_paths', [__DIR__ . '/../fixtures/components']);

    // Ensure fixtures exist (borrowed from previous setup or just mock empty)
    // The command uses ComponentAnalyzer which scans paths. If empty, it returns empty array, but generators still run.
    Config::set('blade-specs.split_by_category', false);

    $this->artisan('blade-specs:generate all')
        ->assertExitCode(0)
        ->expectsOutput("Specs generated successfully for 'cursor' at: $cursorPath")
        ->expectsOutput("Specs generated successfully for 'antigravity' at: $antigravityPath");

    expect(file_exists($cursorPath))->toBeTrue();
    expect(file_exists($antigravityPath))->toBeTrue();

    // Cleanup
    File::deleteDirectory($tempDir);
});

it('generates rules for specific generator', function () {
    // Setup temporary output paths
    $tempDir = __DIR__ . '/../../temp_output_single';
    if (!is_dir($tempDir))
        mkdir($tempDir);

    $cursorPath = $tempDir . '/cursor.mdc';

    // Mock config: enable only cursor by default
    Config::set('blade-specs.enabled', ['cursor']);
    Config::set('blade-specs.generators', [
        'cursor' => [
            'driver' => \DavidGut\BladeLLMSpecs\Generators\CursorGenerator::class,
            'output' => $cursorPath,
        ],
    ]);
    Config::set('blade-specs.component_paths', []);
    Config::set('blade-specs.split_by_category', false);

    // Run without argument should use enabled config (which is just cursor)
    $this->artisan('blade-specs:generate')
        ->assertExitCode(0)
        ->expectsOutput("Specs generated successfully for 'cursor' at: $cursorPath");

    expect(file_exists($cursorPath))->toBeTrue();

    // Cleanup
    File::deleteDirectory($tempDir);
});
