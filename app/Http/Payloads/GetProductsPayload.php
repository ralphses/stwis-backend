<?php

namespace App\Http\Payloads;

class GetProductsPayload
{
    public mixed $userId;
    public mixed $search;
    public mixed $isAdmin;
    public mixed $sort;
    public mixed $status;
    public mixed $category;
    public mixed $subCategory;
    public mixed $amountFrom;
    public mixed $amountTo;

    /**
     * @param mixed $userId
     * @param mixed $search
     * @param mixed $isAdmin
     * @param mixed $sort
     * @param mixed $status
     * @param mixed $category
     * @param mixed $subCategory
     * @param mixed $amountFrom
     * @param mixed $amountTo
     */
    public function __construct(mixed $userId, mixed $search, mixed $isAdmin, mixed $sort, mixed $status, mixed $category, mixed $subCategory, mixed $amountFrom, mixed $amountTo)
    {
        $this->userId = $userId;
        $this->search = $search;
        $this->isAdmin = $isAdmin;
        $this->sort = $sort;
        $this->status = $status;
        $this->category = $category;
        $this->subCategory = $subCategory;
        $this->amountFrom = $amountFrom;
        $this->amountTo = $amountTo;
    }


}
