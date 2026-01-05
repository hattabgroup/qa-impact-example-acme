<?php

namespace Acme\Reports\Cron;

class Daily
{
    public function execute(): array
    {
        return ['orders' => 0];
    }
}
