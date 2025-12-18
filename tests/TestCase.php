<?php

namespace Tests;

use DavidGut\BladeLLMSpecs\BladeLLMSpecsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            BladeLLMSpecsServiceProvider::class,
        ];
    }
}
