<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName,
            'last_name' => fake()->lastName,
            'birthdate' => fake()->date,
            'report_subject' => fake()->text(50),
            'country' => fake()->country,
            'phone' => fake()->phoneNumber,
            'email' => fake()->email,
        ];
    }
}
