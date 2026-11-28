<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionApiController extends Controller
{
    /**
     * List all transactions with customer and order details for the Admin portal.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Transaction::with(['user', 'order.shipping']);

            // Filter by search query
            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('reference', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%")
                             ->orWhere('phone', 'like', "%{$search}%");
                      });
                });
            }

            // Filter by status (PAID, PENDING, FAILED)
            if ($request->filled('status') && strtolower($request->status) !== 'all') {
                $status = strtoupper($request->status);
                if ($status === 'PAID') {
                    $query->whereIn('status', ['PAID', 'SUCCESS', 'COMPLETED']);
                } elseif ($status === 'PENDING') {
                    $query->whereIn('status', ['PENDING', 'CREATED', 'INITIALIZED']);
                } elseif ($status === 'FAILED') {
                    $query->whereIn('status', ['FAILED', 'CANCELLED', 'DECLINED']);
                } else {
                    $query->where('status', $status);
                }
            }

            // Filter by payment method
            if ($request->filled('payment_method') && strtolower($request->payment_method) !== 'all') {
                $query->where('payment_method', 'like', "%{$request->payment_method}%");
            }

            $perPage = $request->integer('per_page', 50);
            $transactions = $query->orderBy('created_at', 'desc')->paginate($perPage);

            // Transform data for frontend consumption
            $transformed = collect($transactions->items())->map(function ($tx) {
                $order = $tx->order;
                $user = $tx->user;
                $shipping = $order?->shipping;

                $customerName = $user?->name 
                    ?? ($shipping ? trim("{$shipping->first_name} {$shipping->last_name}") : null) 
                    ?? 'Customer';
                $customerEmail = $user?->email ?? $shipping?->email ?? '';
                $customerPhone = $user?->phone ?? $shipping?->phone ?? '';

                $rawStatus = strtoupper($tx->status ?? 'PENDING');
                $status = 'PENDING';
                if (in_array($rawStatus, ['PAID', 'SUCCESS', 'COMPLETED'])) {
                    $status = 'PAID';
                } elseif (in_array($rawStatus, ['FAILED', 'CANCELLED', 'DECLINED'])) {
                    $status = 'FAILED';
                }

                return [
                    'id' => $tx->id,
                    'reference' => $tx->reference,
                    'order_reference' => $order?->reference ?? null,
                    'order_no' => $order?->order_no ?? null,
                    'user_id' => $tx->user_id,
                    'customer_name' => $customerName,
                    'customer_email' => $customerEmail,
                    'customer_phone' => $customerPhone,
                    'type' => $tx->type ?? 'Purchase',
                    'amount' => (float) $tx->amount,
                    'fee' => (float) ($tx->fee ?? 0),
                    'payment_method' => $tx->payment_method ?? 'Online Card',
                    'status' => $status,
                    'description' => $tx->description,
                    'gateway_reference' => 'GW-' . strtoupper(substr(md5($tx->reference), 0, 8)),
                    'created_at' => $tx->created_at?->toISOString() ?? now()->toISOString(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'transactions' => $transformed,
                    'pagination' => [
                        'current_page' => $transactions->currentPage(),
                        'last_page' => $transactions->lastPage(),
                        'total' => $transactions->total(),
                    ]
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve transactions: ' . $e->getMessage()
            ], 500);
        }
    }
}
