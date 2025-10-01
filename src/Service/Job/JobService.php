<?php

namespace App\Service\Job;

use App\Service\SkuGenerator;

class JobService
{
    public function __construct(private SkuGenerator $skuGenerator) {}

    public function generateSkuFromName(string $productName): string
    {
        return $this->skuGenerator->generate($productName);
    }
}