<?php

namespace Database\Factories;

use App\Enums\QuestionStatus;
use App\Enums\QuestionType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->user(),

            'title' => fake()->sentence(8),

            'status' => QuestionStatus::WAITING,
            'type' => QuestionType::NORMAL,
        ];
    }

    public function waiting(): static
    {
        return $this->state(fn () => [
            'status' => QuestionStatus::WAITING,
        ]);
    }

    public function answered(): static
    {
        return $this->state(fn () => [
            'status' => QuestionStatus::ANSWERED,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => QuestionStatus::REJECTED,
        ]);
    }

    public function normal(): static
    {
        return $this->state(fn () => [
            'type' => QuestionType::NORMAL,
        ]);
    }

    public function force(): static
    {
        return $this->state(fn () => [
            'type' => QuestionType::FORCE,
        ]);
    }
}
