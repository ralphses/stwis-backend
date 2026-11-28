<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use App\Utils\Utils;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     */
    public function viewAll(User $user): Response
    {
        return
            (
                $user->role === Utils::USER_ROLE_SUPER_ADMIN or
                $user->role === Utils::USER_ROLE_PARTNER or
                $user->role === Utils::USER_ROLE_ADMIN
            ) ?
                Response::allow() :
                Response::denyAsNotFound();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Product $product): Response
    {
        return
            (
                $product->user->id === $user->id or
                $user->role === Utils::USER_ROLE_SUPER_ADMIN or
                $user->role === Utils::USER_ROLE_ADMIN
            ) ?
                Response::allow() :
                Response::denyAsNotFound();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): Response
    {
        return
            (
                $user->role === Utils::USER_ROLE_PARTNER or
                $user->role === Utils::USER_ROLE_SUPER_ADMIN
            ) ?
                Response::allow() :
                Response::denyAsNotFound();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Product $product): Response
    {

        return
            ($product->user->id === $user->id ||
                ($user->role === Utils::USER_ROLE_SUPER_ADMIN &&
                    $product->user->role !== Utils::USER_ROLE_PARTNER)) ?
                Response::allow() :
                Response::denyAsNotFound();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Product $product): Response
    {
        return $this->update($user, $product);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Product $product): Response
    {
        return $this->update($user, $product);
    }
}
