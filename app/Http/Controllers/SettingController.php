<?php

namespace App\Http\Controllers;

use App\Events\AccountUpdateEvent;
use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\UpdateCustomerShippingRequest;
use App\Models\CustomerDetail;
use App\Models\NotificationRequest;
use App\Models\User;
use App\Services\AuthService;
use App\Services\EncryptionService;
use App\Services\ProductCategoryService;
use App\Services\UserService;
use App\Utils\Utils;
use Exception;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{

    protected EncryptionService $encryptionService;
    protected UserService $userService;
    protected ProductCategoryService  $productCategoryService;

    public function __construct(EncryptionService $encryptionService, UserService $userService, ProductCategoryService $productCategoryService)
    {
        $this->encryptionService = $encryptionService;
        $this->userService = $userService;
        $this->productCategoryService = $productCategoryService;
    }


    public function account(Request $request): Response
    {
        $user = $request->user();

        if ($request->user()->can('isCustomer', User::class)) {
            $customerDetails = CustomerDetail::query()
                ->where('customer_id', $user->id)
                ->first();
            return response()->view('dashboard.settings.index', ['user' => $user, 'customerDetail' => $customerDetails]);
        }

        if ($request->user()->can('isSuperAdmin', User::class)) {
            $backgroundColours = Utils::HERO_SECTION_COLOURS;
            $productCategories = $this->productCategoryService->getProductCategoriesForAddProduct();

            return response()->view('dashboard.settings.index', [
                'user' => $user,
                'productCategories' => $productCategories,
                'backgroundColours' => $backgroundColours
            ]);

        }
        return response()->view('dashboard.settings.index', ['user' => $user]);
    }

    public function updateAccount(ProfileUpdateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $category = $request->category;
        $user = $this->userService->getAuthenticatedUser();

        return $this->dispatchAccountUpdateEventAndReturn($user, $data, $category);
    }

    public function updatePassword(PasswordUpdateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = $this->userService->getAuthenticatedUser();

        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        return $this->dispatchAccountUpdateEventAndReturn($user, $data, $data['category']);
    }

    public function lockAccount(Request $request): RedirectResponse
    {
        $data = $request->validate(['category' => 'required']);
        $category = $request->category;
        $user = $this->userService->getAuthenticatedUser();

        return $this->dispatchAccountUpdateEventAndReturn($user, $data, $category);
    }

    public function deleteAccount(Request $request): RedirectResponse
    {

        $data = $request->validate(['category' => 'required']);
        $category = $request->category;
        $user = $this->userService->getAuthenticatedUser();

        return $this->dispatchAccountUpdateEventAndReturn($user, $data, $category);
    }

    public function confirm(Request $request): RedirectResponse
    {
        return $this->confirmRequest(
            $request,
            Utils::NOTIFICATION_CHANNEL_EMAIL,
            'hash');
    }

    public function confirmWithOtp(Request $request): RedirectResponse
    {
        return $this->confirmRequest(
            $request,
            Utils::NOTIFICATION_CHANNEL_SMS,
            'otp');
    }

    public function unlockAccount(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required'],
            'password' => ['required']
        ]);
        $category = $request->category;
        $user = $this->userService->getAuthenticatedUser();

        return $this->dispatchAccountUpdateEventAndReturn($user, $data, $category);
    }

    public function shippingDetailsUpdate(UpdateCustomerShippingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $category = $request->category;

        if (!$category) {
            return back()->with('error', "Invalid request");
        }

        $user = $this->userService->getAuthenticatedUser();

        return $this->dispatchAccountUpdateEventAndReturn($user, $data, $category);
    }

    private function confirmRequest(Request $request, string $channel, string $hashKey): RedirectResponse
    {
        $request->validate([
            $hashKey => ['required', 'string'],
            'category' => ['required', 'string', Rule::in([
                Utils::NOTIFICATION_CATEGORY_ACCOUNT_UPDATE,
                Utils::NOTIFICATION_CATEGORY_PASSWORD_UPDATE,
                Utils::NOTIFICATION_CATEGORY_LOCK_ACCOUNT,
                Utils::NOTIFICATION_CATEGORY_DELETE_ACCOUNT,
                Utils::NOTIFICATION_CATEGORY_UNLOCK_ACCOUNT,
                Utils::NOTIFICATION_CATEGORY_SHIPPING_DETAIL,
                Utils::NOTIFICATION_CATEGORY_PASSWORD_RESET,
            ])],
        ]);


        $user = $request->user();

        // Retrieve latest notification for user account update
        $notificationRequest = NotificationRequest::query()
            ->where('user_id', $user->id)
            ->where('category', $request->category)
            ->where('channel', $channel)
            ->latest()
            ->first();


        // Return with error if no matching notification request found
        if (!$notificationRequest) {
            return redirect(route('dashboard'))->with('error', 'Invalid request. Try again.');
        }

        // Decrypt and verify hash or OTP
        $decryptedHash = $channel === Utils::NOTIFICATION_CHANNEL_EMAIL ?
            $this->encryptionService->decrypt($request->$hashKey) :
            $this->encryptionService->decrypt($notificationRequest->hash, true);

        Log::info("Hashed key decrypted for : " . $user->email ?? $user->phone);

        if (($hashKey === 'hash' && $notificationRequest->hash != $decryptedHash) ||
            ($hashKey === 'otp' && $decryptedHash != ['otp' => $request->otp])) {
            Log::error("Invalid hashed key or OTP supplied by : " . $user->email ?? $user->phone);

            return redirect(route('dashboard'))->with('error', 'Invalid request. Try again.');
        }

        // Update user's account information
        $updateUserAccount = $this->updateUserAccount($user, $notificationRequest);

        if (in_array($notificationRequest->category, [
            Utils::NOTIFICATION_CATEGORY_LOCK_ACCOUNT,
            Utils::NOTIFICATION_CATEGORY_DELETE_ACCOUNT
        ])) {
            Auth::logout();
        }
        return $updateUserAccount;
    }

    private function updateUserAccount($user, NotificationRequest $notificationRequest): RedirectResponse
    {
        try {
            $this->userService->updateUserAccountDetails($notificationRequest, $user);
            Log::info("Account update successful for : " . $user->email ?? $user->phone . ". Category: " . $notificationRequest->category);

            return redirect(route('dashboard.settings.account'))->with('success', 'Account updated successfully.');

        } catch (Exception $e) {
            Log::error("Failed to update account: " . $e->getMessage());
            return redirect(route('dashboard'))->with('error', 'Failed to update account. Please try again.');
        }
    }

    /**
     * @param User $user
     * @param array $data
     * @param mixed $category
     * @return Application|RedirectResponse|Redirector
     */
    private function dispatchAccountUpdateEventAndReturn(User $user, array $data, string $category): RedirectResponse|Redirector|Application
    {
        $channel = $user->preferred_notification_channel ?? Utils::NOTIFICATION_CHANNEL_EMAIL;

        AccountUpdateEvent::dispatch($data, $channel, $category);

        return $channel == Utils::NOTIFICATION_CHANNEL_EMAIL ?
            redirect()->back()->with('success', "A Confirmation $channel has been sent successfully.") :
            redirect(route('dashboard.settings.account.show-otp', ['category' => $category]))->with('success', "A One Time Password has been sent to your phone.");
    }

}
