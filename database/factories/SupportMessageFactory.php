<?php

namespace Database\Factories;

use App\Models\CustomerSupport;
use App\Models\User;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SupportMessage>
 */
class SupportMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'message' => $this->faker->realText(),
            'image' => $this->faker->imageUrl(),
            'reference' => Str::uuid()->toString(),
            'sender_id' => User::query()->where('role', Utils::USER_ROLE_CUSTOMER)->first()->id,
            'status' => $this->faker->randomElement([
                Utils::SUPPORT_MESSAGE_STATUS_READ,
                Utils::SUPPORT_MESSAGE_STATUS_UNREAD,
                Utils::SUPPORT_MESSAGE_STATUS_DELETED,
            ]),
            'ticket_id' => CustomerSupport::query()->inRandomOrder()->first()->id,
        ];
    }
}
