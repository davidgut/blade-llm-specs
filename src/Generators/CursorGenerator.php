<?php

namespace DavidGut\BladeLLMSpecs\Generators;

class CursorGenerator implements RuleGeneratorInterface
{
    public function generate(array $components): string
    {
        $grouped = collect($components)->groupBy('category');
        $output = "# Blade Design System Rules\n\n";

        foreach ($grouped as $category => $items) {
            $output .= "## " . ucfirst($category) . "\n\n";

            foreach ($items as $component) {
                $output .= "### " . $component['name'] . "\n";
                $output .= "- **Component**: `" . $component['name'] . "`\n";

                if (!empty($component['description'])) {
                    $output .= "- **Description**: " . $component['description'] . "\n";
                }

                if (!empty($component['props'])) {
                    $output .= "- **Props**: \n";
                    foreach ($component['props'] as $prop) {
                        $default = isset($prop['default']) ? " = " . json_encode($prop['default']) : "";
                        $output .= "    - `" . $prop['name'] . "` : `" . $prop['type'] . "`" . $default . "\n";
                    }
                }

                if (!empty($component['slots'])) {
                    $output .= "- **Slots**: " . implode(', ', $component['slots']) . "\n";
                }

                if (!empty($component['classes'])) {
                    $output .= "- **Default Classes**: `" . $component['classes'] . "`\n";
                }

                if (!empty($component['variants'])) {
                    $output .= "- **Variants**:\n";
                    foreach ($component['variants'] as $group => $values) {
                        $output .= "  - **" . ucfirst($group) . "**:\n";
                        foreach ($values as $key => $val) {
                            $output .= "    - `" . $key . "`: `" . $val . "`\n";
                        }
                    }
                }

                $output .= "- **Usage**: \n```blade\n" . $component['usage'] . "\n```\n\n";
            }
        }

        return $output;
    }
}
