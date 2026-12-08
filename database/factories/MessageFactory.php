<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'conversation_id' => Conversation::factory(),
            'sender_id' => fn (array $attributes) => Conversation::findOrFail($attributes['conversation_id'])->applicant_id,
            'body' => fake()->paragraph(),
            'read_at' => null,
        ];
    }

    public function from(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'sender_id' => $user->id,
        ]);
    }
}
