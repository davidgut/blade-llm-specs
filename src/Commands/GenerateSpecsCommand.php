<?php

namespace DavidGut\BladeLLMSpecs\Commands;

use Illuminate\Console\Command;
use DavidGut\BladeLLMSpecs\Services\ComponentAnalyzer;
use DavidGut\BladeLLMSpecs\Generators\RuleGeneratorInterface;

class GenerateSpecsCommand extends Command
{
    protected $signature = 'blade-specs:generate {generator? : The name of the generator to use} {--output= : The path to save the generated rules}';
    protected $description = 'Analyze Blade components and generate AI coding rules';

    public function handle()
    {
        $this->info('Analyzing Blade components...');

        $analyzer = new ComponentAnalyzer(
            config('blade-specs.class_whitelist', [])
        );
        $components = $analyzer->analyze(config('blade-specs.component_paths'));

        $inputGenerator = $this->argument('generator');
        $generatorsToRun = [];

        if ($inputGenerator === 'all') {
            $generatorsToRun = array_keys(config('blade-specs.generators'));
        } elseif ($inputGenerator) {
            $generatorsToRun[] = $inputGenerator;
        } else {
            $generatorsToRun = config('blade-specs.enabled', ['cursor']);
        }

        foreach ($generatorsToRun as $generatorName) {
            $generatorConfig = config("blade-specs.generators.{$generatorName}");

            if (!$generatorConfig) {
                $this->error("Generator '{$generatorName}' not found in configuration.");
                continue;
            }

            $driverClass = $generatorConfig['driver'];
            if (!class_exists($driverClass)) {
                $this->error("Generator driver '{$driverClass}' does not exist.");
                continue;
            }

            $generator = new $driverClass();

            if (!$generator instanceof RuleGeneratorInterface) {
                $this->error("Generator driver must implement RuleGeneratorInterface.");
                continue;
            }

            $rules = $generator->generate($components);

            // Use --output only if a single generator is run, otherwise fallback to config output
            if ($this->option('output') && count($generatorsToRun) === 1) {
                $outputPath = $this->option('output');
            } else {
                $outputPath = $generatorConfig['output'];
            }

            // Ensure directory exists
            $dir = dirname($outputPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            file_put_contents($outputPath, $rules);

            $this->info("Specs generated successfully for '{$generatorName}' at: $outputPath");
        }
    }
}
