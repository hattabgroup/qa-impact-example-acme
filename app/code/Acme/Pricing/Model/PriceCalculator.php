<?php

namespace Acme\Pricing\Model;

use Acme\Pricing\Api\PriceCalculatorInterface;

class PriceCalculator implements PriceCalculatorInterface
{
    /** Prices are in cents. */
    public function calculate(string $sku, int $quantity): int
    {
        $total = 1000 * $quantity;

        return $quantity >= 10 ? intdiv($total * 90, 100) : $total;
    }
}
