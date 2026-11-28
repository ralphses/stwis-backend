<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CouponApiController extends Controller
{
    /**
     * List all coupons.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Coupon::query();

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where('code', 'like', "%{$search}%");
            }

            if ($request->filled('status') && strtolower($request->status) !== 'all') {
                $query->where('status', strtoupper($request->status));
            }

            $coupons = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'coupons' => $coupons
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve coupons: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new coupon.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'code' => 'required|string|max:50|unique:coupons,code',
                'rate' => 'required|numeric|min:1|max:100',
                'available_slots' => 'required|integer|min:1',
                'status' => 'nullable|string',
            ]);

            $coupon = Coupon::create([
                'reference' => Str::uuid()->toString(),
                'code' => strtoupper(trim($request->code)),
                'rate' => (float) $request->rate,
                'available_slots' => (int) $request->available_slots,
                'status' => strtoupper($request->input('status', 'ACTIVE')),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Coupon created successfully',
                'data' => [
                    'coupon' => $coupon
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create coupon: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Activate or deactivate a coupon.
     */
    public function toggleStatus(string $reference): JsonResponse
    {
        try {
            $coupon = is_numeric($reference) 
                ? Coupon::find($reference) 
                : Coupon::where('reference', $reference)->orWhere('code', $reference)->first();

            if (!$coupon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Coupon not found'
                ], 404);
            }

            $isCurrentlyActive = strtoupper($coupon->status) === 'ACTIVE';
            $coupon->status = $isCurrentlyActive ? 'CANCELED' : 'ACTIVE';
            $coupon->save();

            $label = $coupon->status === 'ACTIVE' ? 'activated' : 'deactivated';

            return response()->json([
                'success' => true,
                'message' => "Coupon {$coupon->code} has been {$label}",
                'data' => [
                    'coupon' => $coupon
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update coupon status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a coupon.
     */
    public function destroy(string $reference): JsonResponse
    {
        try {
            $coupon = is_numeric($reference) 
                ? Coupon::find($reference) 
                : Coupon::where('reference', $reference)->orWhere('code', $reference)->first();

            if (!$coupon) {
                return response()->json(['success' => false, 'message' => 'Coupon not found'], 404);
            }

            $coupon->delete();

            return response()->json([
                'success' => true,
                'message' => 'Coupon deleted successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete coupon: ' . $e->getMessage()
            ], 500);
        }
    }
}
