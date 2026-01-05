<?php

namespace Acme\Cart\Model;

class Notifier
{
    /** $calculator has no type, so QA Impact cannot prove which calculate() this calls. */
    public function priceChanged($calculator, string $sku): string
    {
        return sprintf('%s now costs %d', $sku, $calculator->calculate($sku, 1));
    }
}
