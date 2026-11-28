<?php

namespace Database\Factories;

use App\Models\GeneralSettings;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GeneralSettings>
 */
class GeneralSettingsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = GeneralSettings::class;

    public function definition(): array
    {
        return [
            //
        ];
    }
}
