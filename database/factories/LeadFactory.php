<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Crm\Lead;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class LeadFactory extends Factory
{
    protected $model = Lead::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date' => $this->faker->date(),
            'full_name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'position' => $this->faker->jobTitle(),
            'company_name' => $this->faker->company(),
            'website' => $this->faker->url(),
            'phone_number' => $this->faker->phoneNumber(),
            'other_phone_number' => $this->faker->phoneNumber(),

            'agent_id' => $this->faker->numberBetween(1, 3),
            'source_id' => $this->faker->numberBetween(1, 6),
            'status_id' => $this->faker->numberBetween(1, 6),
            'priority_id' => $this->faker->numberBetween(1, 4),
        ];
    }
}
