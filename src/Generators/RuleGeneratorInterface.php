<?php

namespace DavidGut\BladeLLMSpecs\Generators;

interface RuleGeneratorInterface
{
    public function generate(array $components): string|array;
}
