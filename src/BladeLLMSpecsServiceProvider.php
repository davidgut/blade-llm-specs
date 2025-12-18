<?php

namespace DavidGut\BladeLLMSpecs;

use DavidGut\BladeLLMSpecs\Commands\GenerateSpecsCommand;
use Illuminate\Support\ServiceProvider;

class BladeLLMSpecsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                GenerateSpecsCommand::class,
            ]);

            $this->publishes([
                __DIR__.'/../config/blade-specs.php' => config_path('blade-specs.php'),
            ], 'blade-specs-config');
        }
    }

    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/blade-specs.php', 'blade-specs'
        );
    }
}
