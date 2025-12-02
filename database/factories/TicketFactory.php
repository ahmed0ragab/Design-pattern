<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\odel=Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
          $priorities = ['low','medium','high','critical'];
        $categories = ['account','technical','bug','business'];
        $statuses = ['pending','inprogress','resolved','escalated'];
        return [
              
            'customer_name' => $this->faker->name(),
            'priority' => $priorities[array_rand($priorities)],
            'category' => $categories[array_rand($categories)],
            'description' => $this->faker->paragraph(),
            'status' => $statuses[array_rand($statuses)],
        
        ];
    }
}
