<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserService;
use App\Utils\Utils;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService) {
        $this->userService = $userService;
    }

    public function index(Request $request): Response
    {
        $role = $request->role;
        $sort = $request->sort;
        $users = $this->userService->getUsersByRole($request->search, $role, $sort);

        if($request->user()->cannot('isSuperAdmin', User::class) and $role != Str::lower(Utils::USER_ROLE_CUSTOMER)) {
            abort(404);
        }

        $sorters = Utils::USER_SORT;
        if ($role != Utils::USER_ROLE_SUPER_ADMIN) {
            unset($sorters["Role"]);
        }
        return response()->view("dashboard.users.index", ['users' => $users, 'sorters' => $sorters, 'role' => $role]);
    }

    public function show(Request $request): Response|RedirectResponse
    {
        $reference = $request->reference;
        $user = $this->userService->getUserByReference($reference);

        if (!$user) {
            return back()->with('error', 'Invalid request');
        }
        return response()->view("dashboard.users.show", ['user' => $user]);
    }

    public function status(Request $request): Response | RedirectResponse
    {
        $reference = $request->reference;

        $changed = $this->userService->changeUserStatus($reference);

        return $changed ?
            back()->with('success', 'User status changed successfully') :
            back()->with('error', 'Invalid request');

    }

    public function destroy(Request $request): Response | RedirectResponse
    {
        $reference = $request->reference;

        $deleted = $this->userService->deleteUser($reference);

        return $deleted ?
            response()->redirectTo(route("dashboard.users"))->with('success', 'User deleted successfully') :
            back()->with('error', 'Invalid request');

    }

    public function becomePartner(Request $request): Response | RedirectResponse
    {
        return response()->view("dashboard.users.become-partner");
    }

    public function createPartner(Request $request)
    {
        // Validate the request
        $request->validate([
            'business_name' => 'required|string|max:255',
            'business_address' => 'required|string|max:500',
            'product_categories' => 'required|array',
            'product_categories.*' => 'exists:product_categories,id'
        ]);

        // Create a new partner entry
        $partner = Partner::create([
            'user_id' => Auth::id(),
            'business_name' => $request->business_name,
            'business_address' => $request->business_address
        ]);

        // Attach product categories
        $partner->productCategories()->sync($request->product_categories);

        return redirect()->back()->with('success', 'Your application has been submitted successfully.');
    }

}
