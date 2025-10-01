<?php

namespace App\Service\Job;

class Product
{
    public function __construct(private JobService $jobService) {}

    public function createSku(string $name): string
    {
        return $this->jobService->generateSkuFromName($name);
    }
}