<?php

namespace Acme\Cart\Controller\Index;

use Acme\Cart\Model\CartItemManagement;

class Add
{
    public function __construct(private CartItemManagement $items)
    {
    }

    public function execute(): int
    {
        return $this->items->add('acme-mug', 1);
    }
}
