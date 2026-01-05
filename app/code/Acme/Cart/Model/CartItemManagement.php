<?php

namespace Acme\Cart\Model;

use Acme\Cart\Api\CartItemManagementInterface;
use Acme\Pricing\Api\PriceCalculatorInterface;

class CartItemManagement implements CartItemManagementInterface
{
    public function __construct(private PriceCalculatorInterface $calculator)
    {
    }

    public function add(string $sku, int $quantity): int
    {
        return $this->calculator->calculate($sku, $quantity);
    }
}
