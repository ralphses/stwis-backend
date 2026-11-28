<?php

namespace Database\Factories;

use App\Models\CustomerSupport;
use App\Models\SupportMessage;
use App\Models\User;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CustomerSupport>
 */
class CustomerSupportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::query()
                ->whereIn('role', [
                    Utils::USER_ROLE_CUSTOMER,
                    Utils::USER_ROLE_PARTNER
                ])
                ->inRandomOrder()
                ->first()
                ->id,
            'ticket_no' => Str::upper(Str::random(10)),
            'reference' => Str::uuid()->toString(),
            'subject' => $this->faker->sentence(),
            'image' => $this->faker->imageUrl(),
            'priority' => $this->faker->randomElement([
                Utils::CUSTOMER_SUPPORT_PRIORITY_HIGH,
                Utils::CUSTOMER_SUPPORT_PRIORITY_MEDIUM,
                Utils::CUSTOMER_SUPPORT_PRIORITY_LOW,
            ]),
            'status' => $this->faker->randomElement([
                Utils::STATUS_CREATED,
                Utils::STATUS_COMPLETED,
                Utils::STATUS_ACTIVE
            ]),
            'department' => $this->faker->randomElement([
                Utils::CUSTOMER_SUPPORT_DEPARTMENT_REPAIRS,
                Utils::CUSTOMER_SUPPORT_DEPARTMENT_SALES,
                Utils::CUSTOMER_SUPPORT_DEPARTMENT_CONSULT,
            ]),
            'handled_by' => User::query()
                ->where('role', Utils::USER_ROLE_ADMIN)
                ->inRandomOrder()
                ->first()
                ->id,
        ];
    }

    public function withMessages(int $count): static
    {
        return $this->has(SupportMessage::factory()->count($count), 'messages');
    }
}
