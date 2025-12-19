<?php

use DavidGut\BladeLLMSpecs\Generators\AntigravityGenerator;
use DavidGut\BladeLLMSpecs\Generators\CursorGenerator;

it('injects canary rule when enabled (Cursor)', function () {
    config(['blade-specs.canary_test' => true]);
    config(['blade-specs.split_by_category' => false]);

    $generator = new CursorGenerator();
    $components = [['name' => 'test', 'category' => 'general', 'usage' => '']];

    $output = $generator->generate($components);

    expect($output)->toContain('# Verification Rule');
    expect($output)->toContain('I am reading the blade.mdc file');
});

it('does not inject canary rule when disabled (Cursor)', function () {
    config(['blade-specs.canary_test' => false]);
    config(['blade-specs.split_by_category' => false]);

    $generator = new CursorGenerator();
    $components = [['name' => 'test', 'category' => 'general', 'usage' => '']];

    $output = $generator->generate($components);

    expect($output)->not->toContain('# Verification Rule');
});

it('injects canary rule with dynamic filename (Cursor Modular)', function () {
    config(['blade-specs.canary_test' => true]);
    config(['blade-specs.split_by_category' => true]);

    $generator = new CursorGenerator();
    $components = [['name' => 'test', 'category' => 'Forms', 'usage' => '']];

    $output = $generator->generate($components);

    expect($output['forms.mdc'])->toContain('# Verification Rule');
    expect($output['forms.mdc'])->toContain('I am reading the forms.mdc file');
});

it('injects canary rule when enabled (Antigravity)', function () {
    config(['blade-specs.canary_test' => true]);
    config(['blade-specs.split_by_category' => false]);

    $generator = new AntigravityGenerator();
    $components = [['name' => 'test', 'category' => 'general', 'usage' => '']];

    $output = $generator->generate($components);

    expect($output)->toContain('# Verification Rule');
    expect($output)->toContain('I am reading the blade.mdc file');
});

it('injects canary rule with dynamic filename (Antigravity Modular)', function () {
    config(['blade-specs.canary_test' => true]);
    config(['blade-specs.split_by_category' => true]);

    $generator = new AntigravityGenerator();
    $components = [['name' => 'test', 'category' => 'Layout', 'usage' => '']];

    $output = $generator->generate($components);

    expect($output['layout.mdc'])->toContain('# Verification Rule');
    expect($output['layout.mdc'])->toContain('I am reading the layout.mdc file');
});
