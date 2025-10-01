<?php

namespace App\Tests\Service;

use App\Service\SkuGenerator;
use PHPUnit\Framework\TestCase;

class SkuGeneratorTest extends TestCase
{

    /**
     * Test that the generated SKU matches the expected format:
     * PROD-{first 4 letters}-{6 hex characters}
     */
    public function testGenerateReturnsCorrectFormat()
    {
        $generator = new SkuGenerator();
        $sku = $generator->generate('Macbook Pro');

        $this->assertMatchesRegularExpression('/^PROD-MACB-[a-f0-9]{6}$/', $sku);
    }

    /**
     * Test that short product names are handled correctly
     * and still produce a valid SKU
     */
    public function testGenerateHandlesShortNames()
    {
        $generator = new SkuGenerator();
        $sku = $generator->generate('TV');

        $this->assertMatchesRegularExpression('/^PROD-TV[a-zA-Z0-9]{0,2}-[a-f0-9]{6}$/', $sku);
    }

    /**
     * Test that special characters are stripped from the product name
     * before generating the SKU
     */
    public function testGenerateStripsSpecialCharacters()
    {
        $generator = new SkuGenerator();
        $sku = $generator->generate('C@fé!');

        $this->assertMatchesRegularExpression('/^PROD-[A-Z]{4}-[a-f0-9]{6}$/', $sku);
    }

}
