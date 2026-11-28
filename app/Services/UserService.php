<?php

namespace App\Services;

use App\Models\CustomerDetail;
use App\Models\NotificationRequest;
use App\Models\User;
use App\Utils\Utils;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UserService
{
    protected EncryptionService $encryptionService;

    public function __construct(EncryptionService $encryptionService)
    {
        $this->encryptionService = $encryptionService;
    }

    public function getUsersByRole(string $search = null, string $role = null, string $sort = null): LengthAwarePaginator
    {
        $query = User::query();

        // Apply filters
        $this->applyRoleFilter($query, $role);
        $this->applySearchFilter($query, $search);
        $this->applySort($query, $sort);
        $this->removeDeletedUsers($query);

        // Paginate the results and retain query string for pagination links
        return $query->paginate(10)->withQueryString();
    }

    /**
     * Apply role filter if provided.
     *
     * @param Builder $query
     * @param string|null $role
     * @return void
     */
    protected function applyRoleFilter(Builder $query, ?string $role): void
    {
        if (!empty($role)) {
            $query->where('role', ucfirst($role));
        }
    }

    /**
     * Apply search filter if provided.
     *
     * @param Builder $query
     * @param string|null $search
     * @return void
     */
    protected function applySearchFilter(Builder $query, ?string $search): void
    {
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%$search%")
                    ->orWhere('email', 'LIKE', "%$search%")
                    ->orWhere('phone', 'LIKE', "%$search%")
                    ->orWhere('role', 'LIKE', "%$search%");
            });
        }
    }

    /**
     * Apply sorting if provided.
     *
     * @param Builder $query
     * @param string|null $sort
     * @return void
     */
    protected function applySort(Builder $query, ?string $sort): void
    {
        if (!empty($sort)) {
            $sortDirection = str_starts_with($sort, '-') ? 'desc' : 'asc'; // Set sort direction
            $sortColumn = ltrim($sort, '-'); // Remove the '-' for the column name
            $query->orderBy(ltrim(Utils::USER_SORT[$sortColumn] ?? $sortColumn, "-"), $sortDirection);
        } else
            $query->orderBy('name');
    }

    public function getUserByReference(string $reference)
    {
        return User::query()->where('reference', $reference)->first();
    }

    public function changeUserStatus(string $reference): bool
    {
        $user = $this->getUserByReference($reference);
        if (!$user) {
            return false;
        }

        $currentStatus = $user->status;


        $newStatus = ($currentStatus == Utils::USER_STATUS_ACTIVE) ?
            Utils::USER_STATUS_INACTIVE :
            Utils::USER_STATUS_ACTIVE;

        $update = $user->update(['status' => $newStatus]);

        return $update;
    }

    public function deleteUser(string $reference): bool
    {
        $user = $this->getUserByReference($reference);
        if (!$user) {
            return false;
        }

        $user->status = Utils::USER_STATUS_DELETED;

        return $user->save();
    }

    private function removeDeletedUsers(Builder $query): void
    {
        $query->whereNot("status", Utils::USER_STATUS_DELETED);
    }

    public function getAuthenticatedUser(): User
    {
        return User::query()->find(auth()->id());
    }


    /**
     * @param NotificationRequest $notificationRequest
     * @param $user
     * @return void
     */
    public function updateUserAccountDetails(NotificationRequest $notificationRequest, $user): void
    {
        $data = $this->encryptionService->decrypt($notificationRequest->data, true)['value'];

        switch ($notificationRequest->category) {
            case Utils::NOTIFICATION_CATEGORY_ACCOUNT_UPDATE:
                $this->updateBasicProfile($user, $data);
                break;
            case Utils::NOTIFICATION_CATEGORY_PASSWORD_UPDATE:
                $this->updateUserPassword($user, $data);
                break;
            case Utils::NOTIFICATION_CATEGORY_LOCK_ACCOUNT:
                $this->lockUserAccount($user);
                break;
            case Utils::NOTIFICATION_CATEGORY_DELETE_ACCOUNT:
                $this->deleteUserAccount($user);
                break;
            case Utils::NOTIFICATION_CATEGORY_UNLOCK_ACCOUNT:
                $this->unlockUserAccount($user, $data);
                break;
            case Utils::NOTIFICATION_CATEGORY_SHIPPING_DETAIL:
                $this->updateCustomerShippingDetails($user, $data);
                break;
        }

        // Delete notification request after successful update
        $notificationRequest->delete();
        Log::info("Account updated for : " . $user->email ?? $user->phone);
    }

    private function lockUserAccount($user): void
    {
        $user->update(['status' => Utils::USER_STATUS_INACTIVE]);
    }

    private function deleteUserAccount($user): void
    {
        $user->update(['status' => Utils::USER_STATUS_DELETED]);

    }

    /**
     * @param $user
     * @param mixed $data
     * @return void
     */
    public function updateBasicProfile($user, mixed $data): void
    {
        $user->update([
            'name' => $data['first_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'preferred_notification_channel' => $data['notification_channel'],
            'two_factor_authentication_enabled' => $data['two_factor_enabled'],
            'two_factor_authentication_channel' => $data['two_factor_channel'],
        ]);
    }

    private function updateUserPassword($user, mixed $data): void
    {
        $user->update([
            'password' => Hash::make($data['new_password']),
        ]);
    }

    private function unlockUserAccount($user, mixed $data): void
    {
        if (Hash::check($data['password'], $user->password)) {
            $user->update(['status' => Utils::USER_STATUS_ACTIVE]);
            Auth::login($user);
        }
    }

    private function updateCustomerShippingDetails($user, mixed $data): void
    {
        CustomerDetail::query()->updateOrCreate(
            ['customer_id' => $user->id], // Match condition
            [
                'shipping_address' => $data['shipping_address'],
                'shipping_city' => $data['shipping_city'],
                'shipping_state' => $data['shipping_state'],
                'contact_phone' => $data['contact_phone'],
            ]
        );
    }

    public function findUserByPhone(string $phone)
    {
        try {
            return User::query()->where('phone', $phone)->firstOrFail();
        }catch (ModelNotFoundException $exception) {
            Log::error("Failed to fetch user with phone : $phone ||" . $exception->getMessage());
            return false;
        }
    }

    public function getUserByEmail(string $email_or_phone)
    {
        try {
            return User::query()
                ->where('email', $email_or_phone)
                ->orWhere('phone', $email_or_phone)
                ->firstOrFail();
        }catch (ModelNotFoundException $exception) {
            Log::error("Failed to fetch user with email or phone : $email_or_phone");
            return false;
        }
    }

    public function createNewUser(array $validatedData)
    {
        return User::query()->create([
            'reference' => Str::uuid()->toString(),
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'] ?? null,
            'password' => Hash::make($validatedData['password']),
            'status' => Utils::USER_STATUS_ACTIVE,
            'role' => Utils::USER_ROLE_CUSTOMER,
        ]);
    }

    public function createPartnerUser($processedRequest)
    {

    }


}
