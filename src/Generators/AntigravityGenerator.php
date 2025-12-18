<?php

namespace DavidGut\BladeLLMSpecs\Generators;

class AntigravityGenerator implements RuleGeneratorInterface
{
    public function generate(array $components): string
    {
        $grouped = collect($components)->groupBy('category');
        $output = "---\n";
        $output .= "description: Blade Design System Rules for Antigravity\n";
        $output .= "globs: *.blade.php\n";
        $output .= "---\n\n";

        $output .= "# Blade Design System Rules\n\n";

        foreach ($grouped as $category => $items) {
            $output .= "## " . ucfirst($category) . "\n\n";

            foreach ($items as $component) {
                $output .= "### " . $component['name'] . "\n";

                if (!empty($component['description'])) {
                    $output .= $component['description'] . "\n\n";
                }

                $output .= "Use the `" . $component['name'] . "` component for " . $category . " elements.\n";
                $output .= "Example: \n```blade\n" . $component['usage'] . "\n```\n";

                if (!empty($component['props'])) {
                    $output .= "Props available:\n";
                    foreach ($component['props'] as $prop) {
                        $default = isset($prop['default']) ? " (default: " . json_encode($prop['default']) . ")" : "";
                        $output .= "- `" . $prop['name'] . "` (" . $prop['type'] . ")" . $default . "\n";
                    }
                }

                if (!empty($component['slots'])) {
                    $output .= "Slots: " . implode(', ', $component['slots']) . "\n";
                }

                if (!empty($component['classes'])) {
                    $output .= "Default styling: `" . $component['classes'] . "`\n";
                }

                if (!empty($component['variants'])) {
                    $output .= "Variants:\n";
                    foreach ($component['variants'] as $group => $values) {
                        $output .= "- " . $group . ":\n";
                        foreach ($values as $key => $val) {
                            $output .= "  - " . $key . ": `" . $val . "`\n";
                        }
                    }
                }

                $output .= "\n";
            }
        }

        return $output;
    }
}
