<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BusinessPartnerRequest;
use App\Models\ProductCategory;
use App\Models\User;
use App\Utils\Utils;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PartnerApiController extends Controller
{
    /**
     * List all partnership applications.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = BusinessPartnerRequest::with(['user', 'productCategories']);

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('business_name', 'like', "%{$search}%")
                      ->orWhere('business_address', 'like', "%{$search}%")
                      ->orWhere('reference', 'like', "%{$search}%")
                      ->orWhere('contact_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%")
                             ->orWhere('phone', 'like', "%{$search}%");
                      });
                });
            }

            if ($request->filled('status') && strtolower($request->status) !== 'all') {
                $query->where('status', strtoupper($request->status));
            }

            $requests = $query->orderBy('created_at', 'desc')->get();

            $transformed = $requests->map(function ($req) {
                $user = $req->user;
                $categories = $req->productCategories->pluck('name')->toArray();

                return [
                    'id' => $req->id,
                    'reference' => $req->reference,
                    'user_id' => $req->user_id,
                    'business_name' => $req->business_name,
                    'business_address' => $req->business_address,
                    'contact_name' => $req->contact_name ?: ($user?->name ?: 'Partner Contact'),
                    'email' => $req->email ?: ($user?->email ?: ''),
                    'phone' => $req->phone ?: ($user?->phone ?: ''),
                    'product_categories' => !empty($categories) ? $categories : ['Smartphones & Tablets'],
                    'description' => $req->description ?: 'Wholesale/Retail partner application',
                    'status' => in_array(strtoupper($req->status), ['ACTIVE', 'APPROVED']) ? 'APPROVED' : (in_array(strtoupper($req->status), ['CANCELED', 'REJECTED']) ? 'REJECTED' : 'PENDING'),
                    'created_at' => $req->created_at?->toISOString() ?: now()->toISOString(),
                    'user' => $user ? [
                        'id' => $user->id,
                        'reference' => $user->reference,
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->phone,
                        'role' => $user->role,
                        'status' => $user->status,
                        'address' => $user->address,
                        'created_at' => $user->created_at?->toISOString() ?: null,
                    ] : null,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'requests' => $transformed,
                    'total' => $transformed->count(),
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve partner requests: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Submit a new partnership application.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'business_name' => 'required|string|max:255',
                'business_address' => 'required|string|max:500',
                'contact_name' => 'nullable|string|max:100',
                'email' => 'nullable|email|max:150',
                'phone' => 'nullable|string|max:30',
                'product_categories' => 'nullable|array',
                'description' => 'nullable|string|max:1000',
            ]);

            // Find or associate user if authenticated or by email
            $user = null;
            if ($request->user()) {
                $user = $request->user();
            } elseif (!empty($validated['email'])) {
                $email = strtolower(trim($validated['email']));
                $user = User::where('email', $email)->first();
                if (!$user) {
                    $user = User::create([
                        'reference' => (string) Str::uuid(),
                        'name' => $validated['contact_name'] ?? $validated['business_name'],
                        'email' => $email,
                        'phone' => $validated['phone'] ?? null,
                        'password' => bcrypt(Str::random(16)),
                        'role' => Utils::USER_ROLE_CUSTOMER,
                        'status' => Utils::USER_STATUS_ACTIVE,
                        'address' => $validated['business_address'],
                        'has_whatsapp_account' => true,
                    ]);
                }
            }

            $ref = 'prq_' . Str::random(8);

            $partnerRequest = BusinessPartnerRequest::create([
                'reference' => $ref,
                'user_id' => $user?->id ?? 1,
                'business_name' => $validated['business_name'],
                'business_address' => $validated['business_address'],
                'contact_name' => $validated['contact_name'] ?? ($user?->name ?: 'Partner Contact'),
                'email' => $validated['email'] ?? ($user?->email ?: ''),
                'phone' => $validated['phone'] ?? ($user?->phone ?: ''),
                'description' => $validated['description'] ?? null,
                'status' => 'PENDING',
            ]);

            // Sync categories if provided
            if (!empty($validated['product_categories'])) {
                $categoryIds = ProductCategory::whereIn('name', $validated['product_categories'])->pluck('id');
                if ($categoryIds->isNotEmpty()) {
                    $partnerRequest->productCategories()->sync($categoryIds);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Partnership application submitted successfully',
                'data' => [
                    'request' => [
                        'id' => $partnerRequest->id,
                        'reference' => $partnerRequest->reference,
                        'business_name' => $partnerRequest->business_name,
                        'business_address' => $partnerRequest->business_address,
                        'contact_name' => $partnerRequest->contact_name,
                        'email' => $partnerRequest->email,
                        'phone' => $partnerRequest->phone,
                        'description' => $partnerRequest->description,
                        'product_categories' => $validated['product_categories'] ?? ['Smartphones & Tablets'],
                        'status' => 'PENDING',
                        'created_at' => $partnerRequest->created_at?->toISOString() ?: now()->toISOString(),
                        'user' => $user ? [
                            'id' => $user->id,
                            'reference' => $user->reference,
                            'name' => $user->name,
                            'email' => $user->email,
                            'phone' => $user->phone,
                            'role' => $user->role,
                            'status' => $user->status,
                            'address' => $user->address,
                            'created_at' => $user->created_at?->toISOString() ?: null,
                        ] : null,
                    ]
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit partner request: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update partner request status (APPROVE / REJECT).
     */
    public function updateStatus(Request $request, string $reference): JsonResponse
    {
        try {
            $req = BusinessPartnerRequest::where('reference', $reference)
                ->orWhere('id', $reference)
                ->first();

            if (!$req) {
                return response()->json([
                    'success' => false,
                    'message' => 'Partner request not found'
                ], 404);
            }

            $status = strtoupper($request->input('status', 'APPROVED'));
            $mappedStatus = in_array($status, ['APPROVED', 'ACTIVE']) ? Utils::STATUS_ACTIVE : Utils::STATUS_CANCELED;

            $req->status = $mappedStatus;
            $req->save();

            // If approved, promote user role to PARTNER if user exists
            if ($mappedStatus === Utils::STATUS_ACTIVE && $req->user) {
                $req->user->role = Utils::USER_ROLE_PARTNER;
                $req->user->save();
            }

            return response()->json([
                'success' => true,
                'message' => "Partner request has been {$status}",
                'data' => [
                    'request' => [
                        'id' => $req->id,
                        'reference' => $req->reference,
                        'business_name' => $req->business_name,
                        'status' => $status,
                        'updated_at' => $req->updated_at?->toISOString() ?: now()->toISOString(),
                    ]
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update partner request: ' . $e->getMessage()
            ], 500);
        }
    }
}
