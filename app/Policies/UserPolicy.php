<?php

namespace App\Policies;

use App\Models\User;
use App\Utils\Utils;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine whether the user has the given role.
     */
    protected function hasRole(User $user, string $role): Response
    {
        return $user->role === $role ?
            Response::allow() :
            Response::denyAsNotFound();
    }

    /**
     * Determine whether the user has one of the given roles.
     */
    protected function hasAnyRole(User $user, array $roles): Response
    {
        return in_array($user->role, $roles) ?
            Response::allow() :
            Response::denyAsNotFound();
    }

    /**
     * Determine whether the user is a customer.
     */
    public function isCustomer(User $user): Response
    {
        return $this->hasRole($user, Utils::USER_ROLE_CUSTOMER);
    }

    /**
     * Determine whether the user is an admin.
     */
    public function isAdmin(User $user): Response
    {
        return $this->hasRole($user, Utils::USER_ROLE_ADMIN);
    }

    /**
     * Determine whether the user is a super admin.
     */
    public function isSuperAdmin(User $user): Response
    {
        return $this->hasRole($user, Utils::USER_ROLE_SUPER_ADMIN);
    }

    /**
     * Determine whether the user is a partner.
     */
    public function isPartner(User $user): Response
    {
        return $this->hasRole($user, Utils::USER_ROLE_PARTNER);
    }

    /**
     * Determine whether the user is a partner or super admin.
     */
    public function isPartnerOrSuperAdmin(User $user): Response
    {
        return $this->hasAnyRole($user, [
            Utils::USER_ROLE_PARTNER,
            Utils::USER_ROLE_SUPER_ADMIN
        ]);
    }

    /**
     * Determine whether the user is any type of admin.
     */
    public function anyAdmin(User $user): Response
    {
        return $this->hasAnyRole($user, [
            Utils::USER_ROLE_PARTNER,
            Utils::USER_ROLE_SUPER_ADMIN,
            Utils::USER_ROLE_ADMIN
        ]);
    }

    /**
     * Determine whether the user is a main admin.
     */
    public function mainAdmin(User $user): Response
    {
        return $this->hasAnyRole($user, [
            Utils::USER_ROLE_SUPER_ADMIN,
            Utils::USER_ROLE_ADMIN
        ]);
    }
}
