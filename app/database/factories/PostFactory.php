<?php

namespace Database\Factories;

use App\Enums\PostStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->lawyer(),

            'title' => fake()->sentence(6),
            'body' => fake()->paragraphs(5, true),

            'status' => PostStatus::DRAFT,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => PostStatus::PUBLISHED,
            'published_at' => now()->subDays(
                fake()->numberBetween(1, 30)
            ),
        ]);
    }

    public function editing(): static
    {
        return $this->state(fn () => [
            'status' => PostStatus::DRAFT,
            'published_at' => null,
        ]);
    }

    public function readyToPublish(): static
    {
        return $this->state(fn () => [
            'status' => PostStatus::READY_TO_PUBLISH,
            'published_at' => null,
        ]);
    }
}
