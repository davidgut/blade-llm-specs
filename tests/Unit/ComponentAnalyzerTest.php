<?php

use DavidGut\BladeLLMSpecs\Services\ComponentAnalyzer;

it('extracts props from blade component with types', function () {
    $content = <<<'BLADE'
@props(['label', 'type' => 'text', 'isAdmin' => false])
<input type="{{ $type }}">
BLADE;

    $tempDir = __DIR__ . '/temp_components';
    if (!is_dir($tempDir))
        mkdir($tempDir);
    file_put_contents($tempDir . '/input.blade.php', $content);

    $analyzer = new ComponentAnalyzer();
    $components = $analyzer->analyze([$tempDir]);

    expect($components)->toHaveKey('x-input');

    $props = $components['x-input']['props'];
    expect($props['label']['type'])->toBe('string'); // default assumption
    expect($props['type']['type'])->toBe('string');
    expect($props['type']['default'])->toBe('text');
    expect($props['isAdmin']['type'])->toBe('boolean');
    expect($props['isAdmin']['default'])->toBe(false);

    // Cleanup
    unlink($tempDir . '/input.blade.php');
    rmdir($tempDir);
});

it('extracts description from docblock', function () {
    $content = <<<'BLADE'
{{-- A reusable button component --}}
<button>Click</button>
BLADE;

    $tempDir = __DIR__ . '/temp_docblock';
    if (!is_dir($tempDir))
        mkdir($tempDir);
    file_put_contents($tempDir . '/btn.blade.php', $content);

    $analyzer = new ComponentAnalyzer();
    $components = $analyzer->analyze([$tempDir]);

    expect($components['x-btn']['description'])->toBe('A reusable button component');

    // Cleanup
    unlink($tempDir . '/btn.blade.php');
    rmdir($tempDir);
});

it('detects slots and generates usage', function () {
    $content = <<<'BLADE'
<div>
    <header>{{ $title }}</header>
    <main>
        {{ $slot }}
    </main>
</div>
BLADE;

    $tempDir = __DIR__ . '/temp_slots';
    if (!is_dir($tempDir))
        mkdir($tempDir);
    file_put_contents($tempDir . '/card.blade.php', $content);

    $analyzer = new ComponentAnalyzer();
    $components = $analyzer->analyze([$tempDir]);

    $slots = $components['x-card']['slots'];
    expect($slots)->toContain('default');
    expect($slots)->toContain('title');

    $usage = $components['x-card']['usage'];
    expect($usage)->toContain('<x-slot:title>');
    expect($usage)->toContain('Default slot content');

    // Cleanup
    unlink($tempDir . '/card.blade.php');
    rmdir($tempDir);
});

it('categorizes root components as general', function () {
    $tempDir = __DIR__ . '/temp_root';
    if (!is_dir($tempDir))
        mkdir($tempDir);

    file_put_contents($tempDir . '/btn.blade.php', '<button class="btn">Click</button>');

    $analyzer = new ComponentAnalyzer();
    $components = $analyzer->analyze([$tempDir]);

    expect($components['x-btn']['category'])->toBe('general');

    // Cleanup
    unlink($tempDir . '/btn.blade.php');
    rmdir($tempDir);
});

it('categorizes sub-directory components based on directory name', function () {
    $tempDir = __DIR__ . '/temp_subdir';
    $formDir = $tempDir . '/form';
    if (!is_dir($tempDir))
        mkdir($tempDir);
    if (!is_dir($formDir))
        mkdir($formDir);

    file_put_contents($formDir . '/input.blade.php', '<input>');

    $analyzer = new ComponentAnalyzer();
    $components = $analyzer->analyze([$tempDir]);

    // x-form.input should be 'form'
    expect($components['x-form.input']['category'])->toBe('form');

    // Cleanup
    unlink($formDir . '/input.blade.php');
    rmdir($formDir);
    rmdir($tempDir);
});

it('extracts variants from php blocks', function () {
    $tempDir = __DIR__ . '/temp_variants';
    if (!is_dir($tempDir))
        mkdir($tempDir);

    $content = <<<'BLADE'
@props(['variant' => 'primary', 'size' => 'md'])
@php
    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-3 py-2 text-sm',
    ];

    $variants = [
        'primary' => 'bg-orange-500 text-white',
        'secondary' => 'bg-gray-500 text-white',
    ];
@endphp
<button {{ $attributes }}>Click</button>
BLADE;

    file_put_contents($tempDir . '/button.blade.php', $content);

    // Whitelist needed to validate classes inside arrays
    $whitelist = ['px-*', 'py-*', 'text-*', 'bg-*'];
    $analyzer = new ComponentAnalyzer($whitelist);
    $components = $analyzer->analyze([$tempDir]);

    $variants = $components['x-button']['variants'];

    expect($variants)->toHaveKey('sizes');
    expect($variants)->toHaveKey('variants');

    expect($variants['sizes']['sm'])->toContain('px-3');

    // Cleanup
    unlink($tempDir . '/button.blade.php');
    rmdir($tempDir);
});
