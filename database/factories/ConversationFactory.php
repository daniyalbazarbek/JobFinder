<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\Conversation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Conversation>
 */
class ConversationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_id' => fn () => Application::factory()->create()->id,
            'applicant_id' => fn (array $attributes) => Application::findOrFail($attributes['application_id'])->user_id,
            'employer_id' => fn (array $attributes) => Application::findOrFail($attributes['application_id'])->vacancy->company->user_id,
            'last_message_at' => null,
        ];
    }
}
