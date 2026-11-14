<?php

namespace Database\Factories;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => fake()->unique()->numerify('09#########'),
            'password' => Hash::make('password'),
            'role' => UserRole::USER,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => UserRole::ADMIN,
        ]);
    }

    public function superAdmin(): static
    {
        return $this->state(fn () => [
            'role' => UserRole::SUPER_ADMIN,
        ]);
    }

    public function lawyer(): static
    {
        return $this->state(fn () => [
            'role' => UserRole::LAWYER,
        ]);
    }

    public function user(): static
    {
        return $this->state(fn () => [
            'role' => UserRole::USER,
        ]);
    }
}
