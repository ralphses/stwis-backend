<?php

namespace App\Utils\Payment;

class Amount
{
    public float $total;
    public string $currency;

    public function __construct(float $total) {
        $this->total = $total * 100;
        $this->currency = "NGN";
    }
}
