<?php

namespace Acme\Pricing\Api;

interface PriceCalculatorInterface
{
    public function calculate(string $sku, int $quantity): int;
}
