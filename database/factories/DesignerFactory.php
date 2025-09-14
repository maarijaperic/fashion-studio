<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Designer>
 */
class DesignerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $specialties = [
            'Haute Couture',
            'Streetwear',
            'Accessories',
            'Evening Wear',
            'Casual Wear',
            'Bridal',
            'Menswear',
            'Children\'s Fashion',
            'Sustainable Fashion',
            'Vintage Revival'
        ];

        $names = [
            'Isabella Chen', 'Marcus Rodriguez', 'Sophie Laurent', 'Ahmed Hassan',
            'Emma Thompson', 'Diego Silva', 'Yuki Tanaka', 'Aisha Patel',
            'Lucas Mueller', 'Zara Williams', 'Chen Wei', 'Maria Garcia',
            'James Anderson', 'Priya Sharma', 'Oliver Brown', 'Fatima Al-Zahra'
        ];

        $name = $this->faker->randomElement($names);
        $email = $this->faker->unique()->safeEmail();

        return [
            'name' => $name,
            'email' => $email,
            'bio' => $this->faker->paragraphs(3, true),
            'specialty' => $this->faker->randomElement($specialties),
            'website' => 'https://' . strtolower(str_replace(' ', '', $name)) . '.com',
            'instagram' => '@' . strtolower(str_replace(' ', '', $name)),
            'profile_image' => 'https://picsum.photos/400/400?random=' . $this->faker->numberBetween(1, 1000),
            'is_active' => $this->faker->boolean(85), // 85% chance of being active
        ];
    }
}
