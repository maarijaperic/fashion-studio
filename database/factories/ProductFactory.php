<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Dress', 'Top', 'Bottom', 'Jacket', 'Coat', 'Suit', 'Skirt',
            'Pants', 'Shorts', 'Blouse', 'Shirt', 'Sweater', 'Cardigan',
            'Accessory', 'Bag', 'Shoes', 'Jewelry', 'Scarf', 'Hat', 'Belt'
        ];

        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '28', '30', '32', '34', '36', '38', '40', '42'];
        $colors = [
            'Black', 'White', 'Navy', 'Red', 'Blue', 'Green', 'Yellow', 'Pink',
            'Purple', 'Orange', 'Brown', 'Gray', 'Beige', 'Cream', 'Gold', 'Silver'
        ];
        $materials = [
            'Cotton', 'Silk', 'Wool', 'Linen', 'Polyester', 'Viscose', 'Leather',
            'Denim', 'Cashmere', 'Chiffon', 'Satin', 'Velvet', 'Tweed', 'Jersey'
        ];

        $productNames = [
            'Elegant', 'Classic', 'Modern', 'Vintage', 'Chic', 'Sophisticated',
            'Trendy', 'Timeless', 'Bold', 'Delicate', 'Structured', 'Flowing',
            'Minimalist', 'Statement', 'Casual', 'Formal', 'Bohemian', 'Urban'
        ];

        $productTypes = [
            'Dress', 'Blouse', 'Pants', 'Jacket', 'Skirt', 'Top', 'Coat',
            'Suit', 'Sweater', 'Cardigan', 'Shirt', 'Shorts', 'Bag', 'Shoes'
        ];

        $name = $this->faker->randomElement($productNames) . ' ' . $this->faker->randomElement($productTypes);
        $sku = $this->faker->unique()->regexify('[A-Z]{3}-[0-9]{4}');

        // Generate multiple product images
        $imageCount = $this->faker->numberBetween(2, 5);
        $images = [];
        for ($i = 0; $i < $imageCount; $i++) {
            $images[] = 'https://picsum.photos/600/800?random=' . $this->faker->numberBetween(1, 1000);
        }

        return [
            'collection_id' => \App\Models\Collection::factory(),
            'name' => $name,
            'description' => $this->faker->paragraphs(2, true),
            'sku' => $sku,
            'price' => $this->faker->randomFloat(2, 25, 1500), // Price between $25 and $1500
            'category' => $this->faker->randomElement($categories),
            'size' => $this->faker->randomElement($sizes),
            'color' => $this->faker->randomElement($colors),
            'material' => $this->faker->randomElement($materials),
            'images' => $images,
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'is_available' => $this->faker->boolean(80), // 80% chance of being available
            'is_featured' => $this->faker->boolean(15), // 15% chance of being featured
        ];
    }
}
