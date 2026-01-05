<?php

namespace Acme\Cart\Api;

interface CartItemManagementInterface
{
    /** Adds a product and returns the line total in cents. */
    public function add(string $sku, int $quantity): int;
}
