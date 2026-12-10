<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliveryAssignment;
use App\Models\Order;
use App\Services\PaymentService;
use App\Utils\Utils;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class DeliveryApiController extends Controller
{
    public function createPaymentAttempt(Request $request, string $token): JsonResponse
    {
        $assignment = $this->findAssignment($token);
        if (!$assignment) return $this->invalidAssignment();
        $order = $assignment->order;
        $provider = strtolower((string) $request->input('payment_gateway'));
        if ($order->payment_method !== Utils::PAYMENT_METHOD_ON_DELIVERY || !in_array($provider, ['opay', '9psb'], true)) {
            return response()->json(['success' => false, 'message' => 'Choose a supported delivery payment provider.'], 422);
        }
        if ($order->payment_status === Utils::PAYMENT_STATUS_PAID || $order->delivery_status === 'DELIVERED') {
            return response()->json(['success' => false, 'message' => 'This order has already been paid or delivered.'], 422);
        }
        $result = app(PaymentService::class)->initiateForOrder($order, $provider, 'DELIVERY_COLLECTION');
        return response()->json($result, ($result['success'] ?? false) ? 200 : 422);
    }

    public function paymentStatus(string $token): JsonResponse
    {
        $assignment = $this->findAssignment($token);
        if (!$assignment) return $this->invalidAssignment();
        $order = $assignment->order;
        $attempt = $order->paymentAttempts()->where('purpose', 'DELIVERY_COLLECTION')->latest()->first();
        if (!$attempt) return response()->json(['success' => true, 'data' => ['status' => 'NONE', 'payment_status' => $order->payment_status]]);
        $result = app(PaymentService::class)->verifyAttempt($order, $attempt);
        return response()->json(['success' => true, 'data' => ['status' => $attempt->fresh()->status, 'payment_status' => $order->fresh()->payment_status, 'amount_collected' => $order->fresh()->amount_collected], 'message' => $result['message'] ?? '']);
    }

    public function assign(Request $request, string $reference): JsonResponse
    {
        $validated = $request->validate([
            'delivery_person_name' => 'required|string|max:120',
            'delivery_person_phone' => 'required|string|max:30',
            'estimated_delivery_date' => 'nullable|date',
            'expires_in_days' => 'nullable|integer|min:1|max:14',
        ]);

        $order = Order::where('reference', $reference)->firstOrFail();
        $previousDeliveryStatus = $order->delivery_status;
        $order->deliveryAssignments()->whereNull('revoked_at')->update([
            'status' => 'REVOKED',
            'revoked_at' => now(),
        ]);

        $rawToken = Str::random(64);
        $assignment = $order->deliveryAssignments()->create([
            'delivery_person_name' => $validated['delivery_person_name'],
            'delivery_person_phone' => $validated['delivery_person_phone'],
            'token_hash' => hash('sha256', $rawToken),
            'token_ciphertext' => Crypt::encryptString($rawToken),
            'token_expires_at' => now()->addDays($validated['expires_in_days'] ?? 7),
            'status' => 'ASSIGNED',
            'assigned_by' => $request->user()->id,
            'assigned_at' => now(),
        ]);

        $order->update([
            'order_status' => 'ASSIGNED',
            'delivery_status' => 'ASSIGNED',
            'estimated_delivery_date' => $validated['estimated_delivery_date'] ?? $order->estimated_delivery_date,
        ]);

        $this->recordEvent($order, 'ASSIGNED', 'Delivery assigned', $assignment, null, $previousDeliveryStatus);

        return response()->json([
            'success' => true,
            'message' => 'Delivery person assigned successfully.',
            'data' => [
                'assignment' => $this->assignmentPayload($assignment),
                'delivery_url' => rtrim(env('FRONTEND_URL', 'https://stwis.com'), '/') . '/delivery/' . $rawToken,
            ],
        ], 201);
    }

    public function revoke(Request $request, string $reference): JsonResponse
    {
        $order = Order::where('reference', $reference)->firstOrFail();
        $previousDeliveryStatus = $order->delivery_status;
        $assignment = $order->deliveryAssignments()->whereNull('revoked_at')->latest()->first();
        if ($assignment) {
            $assignment->update(['status' => 'REVOKED', 'revoked_at' => now()]);
        }

        $order->update(['delivery_status' => 'PENDING']);
        $this->recordEvent($order, 'PENDING', 'Delivery assignment revoked', null, null, $previousDeliveryStatus);

        return response()->json(['success' => true, 'message' => 'Delivery assignment revoked.']);
    }

    public function timeline(Request $request, string $reference): JsonResponse
    {
        $order = Order::with(['deliveryAssignments' => fn($q) => $q->latest(), 'deliveryEvents' => fn($q) => $q->latest()])
            ->where('reference', $reference)->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => [
                'order' => $order,
                'assignments' => $order->deliveryAssignments->map(fn($a) => $this->assignmentPayload($a)),
                'events' => $order->deliveryEvents,
            ],
        ]);
    }

    public function reissueLink(Request $request, string $reference): JsonResponse
    {
        $order = Order::where('reference', $reference)->firstOrFail();
        $assignment = $order->deliveryAssignments()->whereNull('revoked_at')->latest()->first();
        if (!$assignment) {
            return response()->json(['success' => false, 'message' => 'Assign a delivery person before sharing a delivery link.'], 422);
        }

        $rawToken = Str::random(64);
        $assignment->update([
            'token_hash' => hash('sha256', $rawToken),
            'token_ciphertext' => Crypt::encryptString($rawToken),
            'token_expires_at' => now()->addDays(7),
        ]);

        return response()->json([
            'success' => true,
            'data' => ['delivery_url' => $this->deliveryUrl($assignment->fresh())],
        ]);
    }

    public function generateCustomerOtp(Request $request, string $reference): JsonResponse
    {
        $order = Order::with('deliveryAssignments')->where('reference', $reference)->firstOrFail();
        if ((int) $order->user_id !== (int) $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        $assignment = $order->deliveryAssignments()->whereNull('revoked_at')->latest()->first();
        if (!$assignment || $assignment->token_expires_at->isPast()) {
            return response()->json(['success' => false, 'message' => 'No active delivery assignment.'], 409);
        }

        $otp = (string) random_int(100000, 999999);
        $assignment->update([
            'otp_hash' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(30),
            'otp_attempts' => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Share this delivery OTP with the delivery person through WhatsApp.',
            'data' => ['otp' => $otp, 'expires_at' => $assignment->otp_expires_at],
        ]);
    }

    public function resolve(string $token): JsonResponse
    {
        $assignment = $this->findAssignment($token);
        if (!$assignment) {
            return response()->json(['success' => false, 'message' => 'This delivery link is invalid or expired.'], 404);
        }

        return response()->json(['success' => true, 'data' => $this->deliveryPayload($assignment)]);
    }

    public function start(string $token): JsonResponse
    {
        $assignment = $this->findAssignment($token);
        if (!$assignment) return $this->invalidAssignment();
        if (in_array($assignment->order->order_status, ['CANCELED', 'CANCELLED', 'DELIVERED', 'RETURNED'], true)) {
            return response()->json(['success' => false, 'message' => 'This order cannot be dispatched.'], 422);
        }

        $previousDeliveryStatus = $assignment->order->delivery_status;
        $assignment->update(['status' => 'OUT_FOR_DELIVERY', 'started_at' => $assignment->started_at ?: now()]);
        $assignment->order->update(['order_status' => 'OUT_FOR_DELIVERY', 'delivery_status' => 'OUT_FOR_DELIVERY']);
        $this->recordEvent($assignment->order, 'OUT_FOR_DELIVERY', 'Delivery started', $assignment, null, $previousDeliveryStatus);

        return response()->json(['success' => true, 'message' => 'Delivery marked as out for delivery.']);
    }

    public function fail(Request $request, string $token): JsonResponse
    {
        $validated = $request->validate(['reason' => 'required|string|in:Customer unavailable,Customer refused item,Customer refused payment,Wrong address,Could not contact customer,Other']);
        $assignment = $this->findAssignment($token);
        if (!$assignment) return $this->invalidAssignment();
        if ($assignment->order->delivery_status === 'DELIVERED') {
            return response()->json(['success' => false, 'message' => 'This order is already delivered.'], 422);
        }

        $previousDeliveryStatus = $assignment->order->delivery_status;
        $assignment->update(['status' => 'FAILED']);
        $assignment->order->update([
            'order_status' => 'DELIVERY_FAILED',
            'delivery_status' => 'FAILED',
            'delivery_failure_reason' => $validated['reason'],
        ]);
        $this->recordEvent($assignment->order, 'FAILED', 'Delivery attempt failed', $assignment, $validated['reason'], $previousDeliveryStatus);

        return response()->json(['success' => true, 'message' => 'Delivery failure recorded.']);
    }

    public function complete(Request $request, string $token): JsonResponse
    {
        $validated = $request->validate([
            'otp' => 'required|string|size:6',
            'amount_collected' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|in:Cash,Transfer,POS,Gateway',
            'payment_gateway' => 'nullable|string|in:opay,9psb',
            'payment_attempt_reference' => 'nullable|string|max:191',
            'payment_reference' => 'nullable|string|max:191',
        ]);

        $assignment = $this->findAssignment($token);
        if (!$assignment) return $this->invalidAssignment();
        $order = $assignment->order;

        if (!$assignment->otp_hash || !$assignment->otp_expires_at || $assignment->otp_expires_at->isPast()) {
            return response()->json(['success' => false, 'message' => 'The delivery OTP is missing or expired.'], 422);
        }
        if ($assignment->otp_attempts >= 5) {
            return response()->json(['success' => false, 'message' => 'Too many invalid OTP attempts.'], 429);
        }
        if (!Hash::check($validated['otp'], $assignment->otp_hash)) {
            $assignment->increment('otp_attempts');
            return response()->json(['success' => false, 'message' => 'Invalid delivery OTP.'], 422);
        }

        $isPod = $order->payment_method === Utils::PAYMENT_METHOD_ON_DELIVERY;
        if (!$isPod && $order->payment_status !== Utils::PAYMENT_STATUS_PAID) {
            return response()->json(['success' => false, 'message' => 'Prepaid order payment has not been confirmed.'], 422);
        }
        $amountCollected = (float) ($validated['amount_collected'] ?? 0);
        if ($isPod && ($validated['payment_method'] ?? '') === 'Gateway') {
            $attempt = $order->paymentAttempts()->where('purpose', 'DELIVERY_COLLECTION')->where('merchant_reference', $validated['payment_attempt_reference'] ?? '')->first();
            if (!$attempt || $attempt->status !== 'PAID' || $attempt->provider !== ($validated['payment_gateway'] ?? '')) {
                return response()->json(['success' => false, 'message' => 'Gateway payment must be verified before delivery can be completed.'], 422);
            }
            $amountCollected = (float) $attempt->amount;
        }
        if ($isPod && $amountCollected < (float) $order->amount_due) {
            return response()->json(['success' => false, 'message' => 'Collected amount is below the amount due.'], 422);
        }

        $previousDeliveryStatus = $order->delivery_status;
        DB::transaction(function () use ($assignment, $order, $validated, $amountCollected, $isPod, $previousDeliveryStatus) {
            if ($isPod && $order->payment_status !== Utils::PAYMENT_STATUS_PAID) {
                app(PaymentService::class)->markOrderAsPaid($order);
                $order->refresh();
            }

            $assignment->update(['status' => 'DELIVERED', 'completed_at' => now()]);
            $order->update([
                'order_status' => 'DELIVERED',
                'delivery_status' => 'DELIVERED',
                'delivered_at' => now(),
                'payment_status' => $isPod ? Utils::PAYMENT_STATUS_PAID : $order->payment_status,
                'amount_collected' => $isPod ? $amountCollected : $order->amount_collected,
                'amount_due' => 0,
                'delivery_payment_method' => $isPod ? ($validated['payment_method'] ?? null) : null,
                'delivery_payment_reference' => $isPod ? ($validated['payment_reference'] ?? null) : null,
                'delivery_payment_gateway' => $isPod ? ($validated['payment_gateway'] ?? null) : null,
            ]);
            if ($isPod && $order->transaction_id) {
                $order->transaction()->update(['payment_method' => $validated['payment_method'] ?? Utils::PAYMENT_METHOD_ON_DELIVERY, 'status' => Utils::STATUS_COMPLETED]);
            }
            $this->recordEvent($order, 'DELIVERED', 'Delivery completed by delivery person', $assignment, null, $previousDeliveryStatus);
        });

        return response()->json(['success' => true, 'message' => 'Delivery confirmed successfully.']);
    }

    private function findAssignment(string $token): ?DeliveryAssignment
    {
        return DeliveryAssignment::with(['order.user', 'order.shipping', 'order.orderProducts.product'])
            ->where('token_hash', hash('sha256', $token))
            ->whereNull('revoked_at')
            ->where('token_expires_at', '>', now())
            ->first();
    }

    private function invalidAssignment(): JsonResponse
    {
        return response()->json(['success' => false, 'message' => 'This delivery link is invalid or expired.'], 404);
    }

    private function assignmentPayload(DeliveryAssignment $assignment): array
    {
        return [
            'id' => $assignment->id,
            'delivery_person_name' => $assignment->delivery_person_name,
            'delivery_person_phone' => $assignment->delivery_person_phone,
            'status' => $assignment->status,
            'token_expires_at' => $assignment->token_expires_at,
            'assigned_at' => $assignment->assigned_at,
            'started_at' => $assignment->started_at,
            'completed_at' => $assignment->completed_at,
            'delivery_url' => $this->deliveryUrl($assignment),
        ];
    }

    private function deliveryUrl(DeliveryAssignment $assignment): ?string
    {
        if (!$assignment->token_ciphertext) return null;

        try {
            $token = Crypt::decryptString($assignment->token_ciphertext);
            return rtrim(env('FRONTEND_URL', 'https://stwis.com'), '/') . '/delivery/' . $token;
        } catch (\Throwable) {
            return null;
        }
    }

    private function deliveryPayload(DeliveryAssignment $assignment): array
    {
        $order = $assignment->order;
        return [
            'assignment' => $this->assignmentPayload($assignment),
            'order' => [
                'reference' => $order->reference,
                'order_no' => $order->order_no,
                'order_status' => $order->order_status,
                'delivery_status' => $order->delivery_status,
                'payment_method' => $order->payment_method,
                'payment_gateway' => $order->payment_gateway,
                'payment_status' => $order->payment_status,
                'amount_due' => $order->amount_due,
                'delivery_payment_gateway' => $order->delivery_payment_gateway,
                'shipping' => $order->shipping,
                'items' => $order->orderProducts,
            ],
        ];
    }

    private function recordEvent(Order $order, string $newStatus, string $notes, ?DeliveryAssignment $assignment = null, ?string $failureReason = null, ?string $previousStatus = null): void
    {
        $order->deliveryEvents()->create([
            'delivery_assignment_id' => $assignment?->id,
            'previous_status' => $previousStatus ?? $order->delivery_status,
            'new_status' => $newStatus,
            'changed_by_type' => $assignment ? 'DELIVERY_PERSON' : 'ADMIN',
            'changed_by_id' => $assignment ? null : request()->user()?->id,
            'notes' => $notes,
            'failure_reason' => $failureReason,
        ]);
    }
}
