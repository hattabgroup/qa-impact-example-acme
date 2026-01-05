<?php

namespace Acme\Sales\Cron;

use Acme\Pricing\Api\PriceCalculatorInterface;

class Reprice
{
    public function __construct(private PriceCalculatorInterface $calculator)
    {
    }

    public function execute(): void
    {
        $this->calculator->calculate('acme-mug', 1);
    }
}
