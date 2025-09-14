<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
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
        $paymentStatuses = ['pending', 'paid', 'failed', 'refunded'];
        $paymentMethods = ['credit_card', 'paypal', 'bank_transfer', 'cash_on_delivery'];

        $orderNumber = 'ORD-' . $this->faker->unique()->numberBetween(100000, 999999);
        $subtotal = $this->faker->randomFloat(2, 50, 2000);
        $shippingCost = $this->faker->randomFloat(2, 0, 50);
        $taxAmount = $subtotal * 0.08; // 8% tax
        $totalAmount = $subtotal + $shippingCost + $taxAmount;

        return [
            'user_id' => \App\Models\User::factory(),
            'order_number' => $orderNumber,
            'status_id' => $this->faker->numberBetween(1, 6), // Random order status ID
            'total_amount' => $totalAmount,
            'shipping_cost' => $shippingCost,
            'tax_amount' => $taxAmount,
            'shipping_address' => $this->faker->address(),
            'billing_address' => $this->faker->address(),
            'payment_method' => $this->faker->randomElement($paymentMethods),
            'payment_status' => $this->faker->randomElement($paymentStatuses),
            'shipped_at' => $this->faker->optional(0.6)->dateTimeBetween('-30 days', 'now'),
            'delivered_at' => $this->faker->optional(0.4)->dateTimeBetween('-20 days', 'now'),
            'notes' => $this->faker->optional(0.3)->sentence(),
        ];
    }
}
