<?php

namespace App\Utils;


use Illuminate\Support\Str;

class CustomerCart
{

    private array $items;
    private float $total;

    private int $totalItems;
    private int $userId;
    private string $reference;
    private array $couponsApplied;

    /**
     * @param array $items
     * @param int $userId
     * @param string $reference
     */
    public function __construct(array $items, int $userId, string $reference)
    {
        $this->items = $items;
        $this->userId = $userId;
        $this->totalItems = count($this->items);
        $this->total = 0;
        $this->reference = $reference;
        $this->couponsApplied = [];
    }

    public function setTotal(float $total): void
    {
        $this->total = $total;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function getTotalItems(): int
    {
        return $this->totalItems;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function setItems(array $items): void
    {
        $this->items = $items;
        $this->totalItems = count($this->items);
    }

    public function getCouponsApplied(): array
    {
        return $this->couponsApplied;
    }

    public function setCouponsApplied(array $couponsApplied): void {
        $this->couponsApplied = $couponsApplied;
    }

    public function getReference(): string
    {
        return $this->reference;
    }



}
