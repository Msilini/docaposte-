<?php
namespace App\Tests\Service;

use App\Service\SkuGenerator;
use PHPUnit\Framework\TestCase;

class SkuGeneratorTest extends TestCase
{
    public function testGenerateReturnsCorrectFormat(): void
    {
        $generator = new SkuGenerator();
        $sku = $generator->generate('Macbook Pro');

        $this->assertMatchesRegularExpression('/^PROD-MACB-[a-f0-9]{6}$/', $sku);
    }

    public function testGenerateIsStateless(): void
    {
        $generator = new SkuGenerator();
        $sku1 = $generator->generate('Test');
        $sku2 = $generator->generate('Test');

        $this->assertNotEquals($sku1, $sku2);
    }
}

?>
