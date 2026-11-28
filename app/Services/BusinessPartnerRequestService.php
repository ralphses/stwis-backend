<?php

namespace App\Services;

use App\Models\BusinessPartnerRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BusinessPartnerRequestService
{
    protected ProductCategoryService $productCategoryService;

    public function __construct(ProductCategoryService $productCategoryService) {
        $this->productCategoryService = $productCategoryService;
    }
    public function createRequest(array $data)
    {
        $partnerRequest = BusinessPartnerRequest::create([
            'user_id' => Auth::id(),
            'reference' => Str::uuid()->toString(),
            'business_name' => $data['business_name'],
            'business_address' => $data['business_address'],
        ]);

        $categories = array_map(function ($category) {
            return $this->productCategoryService->getCategoryByRef($category)->id;
        }, $data['product_categories']);


        $partnerRequest->productCategories()->sync($categories);

        return $partnerRequest;
    }

    public function getAllRequests($search = null, $perPage = 10)
    {
        $query = BusinessPartnerRequest::with('user', 'productCategories');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('business_name', 'like', "%$search%")
                    ->orWhere('business_address', 'like', "%$search%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%$search%");
                    });
            });
        }

        return $query->paginate($perPage);
    }

    public function getRequestByUserId($id)
    {
        return BusinessPartnerRequest::with('user', 'productCategories')->where('user_id', $id)->first();
    }

    public function updateRequestStatus($reference, $status)
    {
        $request = BusinessPartnerRequest::where('reference', $reference)->first();
        $request->update(['status' => $status]);
        return $request;
    }

    public function deleteRequest($reference)
    {
        $request = BusinessPartnerRequest::where('reference', $reference)->first();
        $request->delete();
    }

}
