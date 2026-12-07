<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    public function definition(): array
    {
        $companyNames = [
            'TechSoft Kazakhstan', 'Astana Digital', 'Almaty Cloud', 'KazTelecom',
            'FinTech Labs', 'ByteWorks', 'CodeStar KZ', 'NexaGroup',
            'Quantum Solutions', 'SmartLab', 'DataBridge', 'CloudPeak',
            'DevHub Kazakhstan', 'InnoTech Asia', 'Silk Way IT',
        ];

        return [
            'user_id' => User::factory()->employer(),
            'name' => fake()->randomElement($companyNames).' '.fake()->companySuffix(),
            'description' => fake()->paragraphs(2, true),
            'website' => 'https://'.fake()->domainName(),
            'logo_url' => fake()->optional()->imageUrl(300, 300, 'business'),
            'location' => fake()->randomElement(['Алматы', 'Астана', 'Шымкент', 'Караганда', 'Актобе']),
        ];
    }
}
