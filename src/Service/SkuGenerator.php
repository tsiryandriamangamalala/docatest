<?php

namespace App\Service;

class SkuGenerator
{

    /**
     * Generates a unique SKU for a given product name.
     *
     * Format: PROD-{first 4 letters of product name}-{random string}
     * Example: "Macbook Pro" → PROD-MACB-a8d3f1c
     */
    public function generate(string $productName): string
    {
        // Normalize accented characters
        $normalized = iconv('UTF-8', 'ASCII//TRANSLIT', $productName);

        // Remove non-alphabetic characters
        $clean = preg_replace('/[^a-zA-Z]/', '', $normalized ?? '');

        // Uppercase and take first 4 characters, pad if needed
        $prefix = strtoupper(str_pad(substr($clean, 0, 4), 4, 'X'));

        // Generate random suffix
        $suffix = bin2hex(random_bytes(3));

        return "PROD-{$prefix}-{$suffix}";
    }

}
