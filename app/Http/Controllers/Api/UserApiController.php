<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomerSupport;
use App\Models\SupportMessage;
use App\Models\User;
use App\Utils\Utils;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class UserApiController extends Controller
{
    /**
     * List all users for admin directory.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = User::query();

            if ($request->filled('role') && $request->role !== 'All') {
                $query->where('role', $request->role);
            }

            if ($request->filled('status') && $request->status !== 'All') {
                $query->where('status', $request->status);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            }

            $users = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'users' => $users
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch users.'
            ], 500);
        }
    }

    /**
     * Toggle user status (Active / Suspended).
     */
    public function toggleStatus(string $reference): JsonResponse
    {
        try {
            $actor = request()->user();
            $user = User::where('reference', $reference)->orWhere('id', $reference)->first();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not found'], 404);
            }

            if ($user->role !== Utils::USER_ROLE_CUSTOMER
                && $actor?->role !== Utils::USER_ROLE_SUPER_ADMIN) {
                return response()->json(['success' => false, 'message' => 'Only a Super Admin may manage administrator accounts.'], 403);
            }

            if ((int) $actor?->id === (int) $user->id) {
                return response()->json(['success' => false, 'message' => 'You cannot suspend your own account.'], 422);
            }

            $newStatus = strtolower($user->status ?? '') === 'active' ? 'Suspended' : 'Active';
            $user->status = $newStatus;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => "User status updated to {$newStatus}",
                'data' => ['user' => $user]
            ]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update user.'], 500);
        }
    }

    /**
     * Update user profile information.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        try {
            $user->update($validated);

            if ($user->wasChanged('role') && $user->role !== Utils::USER_ROLE_SUPER_ADMIN) {
                $remainingSuperAdmins = User::where('role', Utils::USER_ROLE_SUPER_ADMIN)->count();
                if ($remainingSuperAdmins < 1) {
                    return response()->json(['success' => false, 'message' => 'At least one Super Admin must remain.'], 422);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'data' => [
                    'user' => $user->fresh()
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile.'
            ], 500);
        }
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        try {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password updated successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update password'
            ], 500);
        }
    }

    /**
     * List user support tickets.
     */
    public function supportTickets(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $tickets = CustomerSupport::where('user_id', $user->id)
            ->with(['messages'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $tickets
        ]);
    }

    /**
     * Create support ticket.
     */
    public function createTicket(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'priority' => 'nullable|string|in:low,medium,high',
        ]);

        try {
            $ticket = CustomerSupport::create([
                'reference' => Str::uuid()->toString(),
                'user_id' => $user->id,
                'subject' => $validated['subject'],
                'priority' => $validated['priority'] ?? 'medium',
                'status' => 'open',
            ]);

            SupportMessage::create([
                'reference' => Str::uuid()->toString(),
                'customer_support_id' => $ticket->id,
                'user_id' => $user->id,
                'message' => $validated['message'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Support ticket created successfully',
                'data' => $ticket
            ], 201);
        } catch (Exception $e) {
            Log::error("Create ticket error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create support ticket'
            ], 500);
        }
    }

    /**
     * Update user details and role from admin directory.
     */
    public function updateUser(Request $request, string $reference): JsonResponse
    {
        try {
            if ($request->user()?->role !== Utils::USER_ROLE_SUPER_ADMIN) {
                return response()->json(['success' => false, 'message' => 'Only a Super Admin may edit users.'], 403);
            }

            $user = User::where('reference', $reference)->orWhere('id', $reference)->first();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not found'], 404);
            }

            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|unique:users,email,' . $user->id,
                'phone' => 'nullable|string|max:20',
                'role' => 'sometimes|string|in:Customer,Admin,Super Admin,Partner',
                'status' => 'sometimes|string|in:Active,Suspended,Inactive',
                'address' => 'nullable|string|max:500',
            ]);

            if (isset($validated['role'])
                && $user->role === Utils::USER_ROLE_SUPER_ADMIN
                && $validated['role'] !== Utils::USER_ROLE_SUPER_ADMIN
                && User::where('role', Utils::USER_ROLE_SUPER_ADMIN)->count() <= 1) {
                return response()->json(['success' => false, 'message' => 'At least one Super Admin must remain.'], 422);
            }

            $user->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'User details updated successfully',
                'data' => ['user' => $user->fresh()]
            ]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update user.'], 500);
        }
    }
}

