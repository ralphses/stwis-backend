<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderShipping;

class OrderShippingService
{

    public function createShipping(mixed $validatedData, Order $order): void
    {
        $fullName = $validatedData['name'] ?? trim(($validatedData['first_name'] ?? '') . ' ' . ($validatedData['last_name'] ?? ''));
        if (empty($fullName)) {
            $fullName = 'Customer';
        }

        OrderShipping::query()->create([
            'order_id' => $order->id,
            'name' => $fullName,
            'phone' => $validatedData['phone'] ?? '',
            'address' => $validatedData['address'] ?? '',
            'address2' => $validatedData['address2'] ?? '',
            'landmark' => $validatedData['landmark'] ?? ($validatedData['address'] ?? ''),
            'state' => $validatedData['state'] ?? '',
            'amount' => $order->total_price,
            'lga' => $validatedData['lga'] ?? '',
            'additionalInfo' => $validatedData['additionalInfo'] ?? ($validatedData['notes'] ?? ''),
        ]);
    }
}
