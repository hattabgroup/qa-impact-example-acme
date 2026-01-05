<?php

namespace Acme\Pricing\Model;

use Acme\Pricing\Api\PriceCalculatorInterface;

class PriceCalculator implements PriceCalculatorInterface
{
    /** Prices are in cents. */
    public function calculate(string $sku, int $quantity): int
    {
        return 1000 * $quantity;
    }
}
