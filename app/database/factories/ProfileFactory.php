<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->lawyer(),

            'name' => fake()->name(),
            'phone' => fake()->unique()->numerify('09#########'),

            'profile_picture' => 'profiles/default.jpg',

            'certificate_picture' => 'certificate/default.jpg'
        ];
    }
}
