<?php

namespace DavidGut\BladeLLMSpecs\Services;

use Illuminate\Support\Str;
use Symfony\Component\Finder\Finder;

class ComponentAnalyzer
{
    protected $classWhitelist;

    public function __construct(array $classWhitelist = [])
    {
        $this->classWhitelist = $classWhitelist;
    }

    public function analyze(array $paths): array
    {
        $components = [];

        foreach ($paths as $path) {
            if (!is_dir($path)) {
                continue;
            }

            $finder = new Finder();
            $finder->files()->in($path)->name('*.blade.php');

            foreach ($finder as $file) {
                $name = $this->getComponentName($file, $path);
                $content = $file->getContents();

                $components[$name] = [
                    'name' => $name,
                    'path' => $file->getRealPath(),
                    'props' => $this->extractPropsWithTypes($content),
                    'classes' => $this->extractClasses($content),
                    'category' => $this->categorize($name),
                    'variants' => $this->extractVariants($content),
                    'slots' => $this->extractSlots($content),
                    'type' => $this->extractType($content), // Placeholder for next step
                    'description' => $this->extractDescription($content), // Placeholder for next step
                    'usage' => $this->generateUsageExample($name, $content),
                ];
            }
        }

        return $components;
    }

    protected function getComponentName($file, $basePath): string
    {
        $relativePath = $file->getRelativePathname();
        $name = str_replace(['/', '.blade.php'], ['.', ''], $relativePath);

        return 'x-' . $name;
    }

    protected function extractVariants(string $content): array
    {
        $variants = [];

        // Match variable assignments that look like arrays in PHP blocks
        // e.g. $sizes = [...]; or $variants = [...];
        if (preg_match_all('/\$(\w+)\s*=\s*(\[.*?\]);/s', $content, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $varName = $match[1];
                $arrayString = $match[2];

                try {
                    $array = eval ("return $arrayString;");

                    if (!is_array($array)) {
                        continue;
                    }

                    // Check if this array looks like styling options
                    // We check if values contain whitelisted classes
                    $hasStyles = false;
                    foreach ($array as $key => $value) {
                        // Only check string values
                        if (!is_string($value))
                            continue;

                        $classes = explode(' ', $value);
                        foreach ($classes as $class) {
                            if ($this->matchesWhitelist($class)) {
                                $hasStyles = true;
                                break 2; // Found at least one style, valid array
                            }
                        }
                    }

                    if ($hasStyles) {
                        // Filter the values to only include whitelisted classes
                        $filteredArray = [];
                        foreach ($array as $key => $value) {
                            if (!is_string($value)) {
                                $filteredArray[$key] = $value;
                                continue;
                            }

                            $classes = explode(' ', $value);
                            $filteredClasses = [];
                            foreach ($classes as $class) {
                                if ($this->matchesWhitelist($class)) {
                                    $filteredClasses[] = $class;
                                }
                            }
                            $filteredArray[$key] = implode(' ', $filteredClasses);
                        }
                        $variants[$varName] = $filteredArray;
                    }

                } catch (\Throwable $e) {
                    continue;
                }
            }
        }

        return $variants;
    }

    protected function extractSlots(string $content): array
    {
        $slots = [];

        // Check for default slot
        if (str_contains($content, '{{ $slot }}') || str_contains($content, '{!! $slot !!}')) {
            $slots[] = 'default';
        }

        // Check for named slots usage: $header, $footer, etc. or {{ $header }}
        // We look for variables that are NOT in @props
        // Simple heuristic: look for {{ $variable }} or {!! $variable !!}
        // This is imperfect but covers common cases

        // Find all variables used
        preg_match_all('/\{\{\s*\$(\w+)\s*\}\}/', $content, $matches);
        $usedVars = array_unique($matches[1]);

        // Get props to exclude them
        $props = $this->extractProps($content);
        // Props extracts just names, but we need to handle if it returns keys or values
        // Actually extractProps returns a list of names.

        $potentialSlots = array_diff($usedVars, $props, ['slot', 'attributes']);

        foreach ($potentialSlots as $var) {
            // Filter out common blade variables or loop variables if possible
            // For now, accept them as potential slots if they look like slots
            $slots[] = $var;
        }

        return $slots;
    }

    protected function extractType(string $content): ?string
    {
        return null; // Deprecated, handled in extractPropsWithTypes
    }

    protected function extractPropsWithTypes(string $content): array
    {
        preg_match('/@props\(\s*(\[.*?\])\s*\)/s', $content, $matches);

        if (empty($matches)) {
            return [];
        }

        try {
            $propsArray = eval ("return {$matches[1]};");

            if (!is_array($propsArray)) {
                return [];
            }

            $propsWithTypes = [];
            foreach ($propsArray as $key => $value) {
                if (is_int($key)) {
                    // Indexed array: name only (e.g. ['label'])
                    // Default type: string/mixed
                    $propsWithTypes[$value] = [
                        'name' => $value,
                        'type' => 'string', // Default validation guess
                        'default' => null,
                    ];
                } else {
                    // Associative array: name => default value
                    $type = gettype($value);
                    if ($type === 'NULL')
                        $type = 'mixed';

                    $propsWithTypes[$key] = [
                        'name' => $key,
                        'type' => $type,
                        'default' => $value,
                    ];
                }
            }

            return $propsWithTypes;
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function extractDescription(string $content): ?string
    {
        // Look for blade comment at the start of the file
        // {{-- Description text --}}
        if (preg_match('/^\{\{--(.*?)--\}\}/s', trim($content), $matches)) {
            return trim($matches[1]);
        }
        return null;
    }


    protected function matchesWhitelist(string $class): bool
    {
        if (empty($this->classWhitelist)) {
            return true;
        }

        foreach ($this->classWhitelist as $pattern) {
            if (Str::is($pattern, $class)) {
                return true;
            }
        }

        return false;
    }

    protected function extractClasses(string $content): string
    {
        $classes = [];

        // Extract static classes: class="foo bar"
        if (preg_match('/class=["\']([^"\']+)["\']/', $content, $matches)) {
            $classes = array_merge($classes, explode(' ', $matches[1]));
        }

        // Extract merged classes: $attributes->merge(['class' => 'foo bar'])
        // We look for 'class' => '...' inside merge()
        if (preg_match('/->merge\(\s*\[.*[\'"]class[\'"]\s*=>\s*[\'"]([^"\']+)[\'"].*\]\s*\)/s', $content, $matches)) {
            $classes = array_merge($classes, explode(' ', $matches[1]));
        }

        $classes = array_unique(array_filter($classes));

        $filtered = [];
        foreach ($classes as $class) {
            if ($this->matchesWhitelist($class)) {
                $filtered[] = $class;
            }
        }

        return implode(' ', $filtered);
    }

    protected function extractProps(string $content): array
    {
        preg_match('/@props\(\s*(\[.*?\])\s*\)/s', $content, $matches);

        if (empty($matches)) {
            return [];
        }

        try {
            // Evaluates the array definition string into a PHP array
            $propsArray = eval ("return {$matches[1]};");

            if (!is_array($propsArray)) {
                return [];
            }

            $props = [];
            foreach ($propsArray as $key => $value) {
                if (is_int($key)) {
                    // Indexed array: value is the prop name (e.g. ['label'])
                    $props[] = $value;
                } else {
                    // Associative array: key is the prop name (e.g. ['type' => 'text'])
                    $props[] = $key;
                }
            }

            return $props;
        } catch (\Throwable $e) {
            // Fallback or ignore if parsing fails
            return [];
        }
    }

    protected function categorize(string $name): string
    {
        // Name is like x-form.input or x-button
        // Use regex or string manipulation to get the first segment
        if (Str::contains($name, '.')) {
            $parts = explode('.', $name);
            $prefix = str_replace('x-', '', $parts[0]);
            return $prefix;
        }

        return 'general';
    }

    protected function generateUsageExample(string $name, string $content): string
    {
        $slots = $this->extractSlots($content);
        $hasDefaultSlot = in_array('default', $slots);
        $namedSlots = array_diff($slots, ['default']);

        $output = "<{$name}";

        // Add a few props if available (heuristic)
        $props = $this->extractProps($content);
        if (!empty($props)) {
            // Just take the first 2 props for example
            foreach (array_slice($props, 0, 2) as $prop) {
                $output .= " {$prop}=\"...\"";
            }
        }

        if (empty($slots)) {
            $output .= " />";
            return $output;
        }

        $output .= ">\n";

        foreach ($namedSlots as $slot) {
            $output .= "    <x-slot:{$slot}>\n        Slot {$slot} content...\n    </x-slot:{$slot}>\n";
        }

        if ($hasDefaultSlot) {
            $output .= "    Default slot content...\n";
        }

        $output .= "</{$name}>";

        return $output;
    }
}
