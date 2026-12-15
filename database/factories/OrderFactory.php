<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'role' => 'kasir',
                'is_active' => true,
                'status' => 'active',
            ]),
            'order_code' => fake()->unique()->numerify('CH-######'),
            'checkout_token' => (string) Str::uuid(),
            'order_type' => 'dine_in',
            'customer_name' => null,
            'payment_method' => 'cash',
            'total_price' => 10000,
            'paid_amount' => 10000,
            'change_amount' => 0,
        ];
    }
}
