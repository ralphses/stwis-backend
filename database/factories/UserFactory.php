<?php

namespace Database\Factories;

use App\Models\User;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference' => Str::uuid()->toString(),
            'name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'two_factor_authentication_enabled' => fake()->boolean(40),
            'preferred_notification_channel' => fake()->randomElement(
                [
                    Utils::NOTIFICATION_CHANNEL_EMAIL,
                    Utils::NOTIFICATION_CHANNEL_SMS,
                    Utils::NOTIFICATION_CHANNEL_NONE
                ]
            ),
            'two_factor_authentication_channel' => fake()->randomElement(
                [
                    Utils::NOTIFICATION_CHANNEL_EMAIL,
                    Utils::NOTIFICATION_CHANNEL_SMS
                ]
            ),
            'status' => fake()->randomElement(
                [
                    Utils::USER_STATUS_ACTIVE,
                    Utils::USER_STATUS_INACTIVE,
                    Utils::USER_STATUS_DELETED
                ]
            ),
            'role' => fake()->randomElement(
                [
                    Utils::USER_ROLE_SUPER_ADMIN,
                    Utils::USER_ROLE_ADMIN,
                    Utils::USER_ROLE_PARTNER,
                    Utils::USER_ROLE_CUSTOMER
                ]
            ),
            'address' => fake()->address(),
            'has_whatsapp_account' => fake()->boolean(65),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
