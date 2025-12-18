# Blade LLM Specs

This package analyzes your Laravel Blade components and generates coding rules for AI assistants like Cursor and Antigravity. It helps LLMs understand your specific design system, components, and props.

## Installation

```bash
composer require davidgut/blade-llm-specs
```

## Usage

Generate the rules:

```bash
php artisan blade-specs:generate
```

By default, this runs the generators defined in your config. You can also run specific ones:

```bash
php artisan blade-specs:generate cursor
php artisan blade-specs:generate antigravity
php artisan blade-specs:generate all
```

## Configuration

Publish the config file:

```bash
php artisan vendor:publish --tag=blade-specs-config
```

You can define which generators are enabled by default and where they output their files.

## Watch Mode

To automatically regenerate rules when you change a component, add the Vite plugin to your `vite.config.js`:

```js
import bladeSpecs from './vendor/davidgut/blade-llm-specs/resources/js/vite-plugin';

export default defineConfig({
    plugins: [
        // ...
        bladeSpecs(),
    ],
});
```

## Component Analysis Features

### Class Whitelist

By default, the package extracts valid utility classes from your components to help the AI understand your styling. To avoid noise, you can configure a whitelist of patterns in `config/blade-specs.php`:

```php
'class_whitelist' => [
    'bg-*',
    'text-*',
    'p-*',
    'm-*',
    // ...
],
```

### Categorization

The package uses a simple directory-based categorization strategy:

- **Subdirectories**: Components in folders (e.g., `components/form/input.blade.php`) are categorized by their folder name (e.g., `form`).
- **Root**: Components in the root `components` directory are categorized as `general`.

### Variant Analysis & Design Options

The analyzer goes beyond props and scans your `@php` blocks for design logic. If you define arrays like `$sizes` or `$variants`, the package will extract them and include them in the generated rules.

**Example:**

```blade
@php
    $sizes = [
        'sm' => 'px-3 py-1.5',
        'md' => 'px-4 py-2',
    ];
@endphp
```

The generated rules will explicitly list these options, allowing the AI to know exactly which `size` props are valid and what styles they apply.

### Advanced Analysis

The package now performs deeper analysis to help the AI write better code:

#### Type Inference
It guesses prop types from their default values in `@props`:
- `false` → `boolean`
- `'text'` → `string`
- `[]` → `array`
- `10` → `integer`

#### Slot Detection
It scans your Blade files for usage of `$slot` and named slots (like `{{ $header }}`). The generated usage examples will include these slots, showing the AI exactly how to use them:

```blade
<x-card title="...">
    <x-slot:header>
        Slot header content...
    </x-slot:header>
    Default slot content...
</x-card>
```

#### Docblocks
Add a standard blade comment at the top of your component file, and it will be used as the component's description:

```blade
{{-- A flexible card component with header and footer slots --}}
<div class="card">...</div>
```

## License

MIT
