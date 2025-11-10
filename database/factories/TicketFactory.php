<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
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
        return [
            'customer_id'=>Customer::inRandomOrder()->first()->id,
            'title'=>$this->faker->sentence(),
            'description'=>$this->faker->paragraph(),
            'status'=>$this->faker->randomElement([TicketService::STATUS_NEW, TicketService::STATUS_IN_PROGRESS, TicketService::STATUS_CLOSED]),
            'manager_worked_at'=>$this->faker->dateTimeBetween('now', '+2 weeks'),
        ];
    }
}
