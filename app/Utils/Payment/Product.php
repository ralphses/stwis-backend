<?php

namespace App\Utils\Payment;

class Product
{
    public string $description;
    public string $name;
    public string $reference;

    public function __construct(string $description, string $reference) {
        $this->description = $description;
        $this->name = "Customer Order";
        $this->reference = $reference;
    }
}
