<?php

namespace Database\Factories;

use App\Enums\MessageOwner;
use App\Models\Message;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MessageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'question_id' => Question::factory(),

            'parent_id' => null,

            'writer_id' => User::factory()->user(),

            'body' => fake()->paragraph(),

            'owner' => MessageOwner::USER,
        ];
    }

    public function lawyer(): static
    {
        return $this->state(fn () => [
            'writer_id' => User::factory()->lawyer(),
            'owner' => MessageOwner::LAWYER,
        ]);
    }

    public function user(): static
    {
        return $this->state(fn () => [
            'writer_id' => User::factory()->user(),
            'owner' => MessageOwner::USER,
        ]);
    }

    public function replyTo(Message $parent): static
    {
        return $this->state(fn () => [
            'question_id' => $parent->question_id,
            'parent_id' => $parent->id,
        ]);
    }
}
