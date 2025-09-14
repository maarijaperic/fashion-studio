<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Collection>
 */
class CollectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $seasons = [
            'Spring/Summer 2024',
            'Fall/Winter 2024',
            'Spring/Summer 2025',
            'Fall/Winter 2025',
            'Resort 2024',
            'Pre-Fall 2024',
            'Cruise 2024',
            'Capsule Collection'
        ];

        $themes = [
            'Urban Elegance',
            'Nature\'s Palette',
            'Minimalist Dreams',
            'Vintage Revival',
            'Futuristic Romance',
            'Bohemian Rhapsody',
            'Industrial Chic',
            'Garden Party',
            'Midnight Mystique',
            'Sunset Boulevard',
            'Ocean Breeze',
            'Mountain Peak',
            'Desert Bloom',
            'City Lights',
            'Forest Whisper'
        ];

        $collectionNames = [
            'Ethereal', 'Metropolis', 'Wildflower', 'Neon Dreams', 'Golden Hour',
            'Midnight', 'Aurora', 'Crimson', 'Azure', 'Emerald', 'Violet',
            'Sunset', 'Dawn', 'Twilight', 'Starlight', 'Moonbeam', 'Firefly',
            'Butterfly', 'Phoenix', 'Dragonfly', 'Hummingbird', 'Swan',
            'Lotus', 'Rose', 'Lily', 'Orchid', 'Jasmine', 'Magnolia'
        ];

        $year = $this->faker->numberBetween(2023, 2025);
        $launchDate = $this->faker->dateTimeBetween("$year-01-01", "$year-12-31");

        return [
            'designer_id' => \App\Models\Designer::factory(),
            'name' => $this->faker->randomElement($collectionNames),
            'description' => $this->faker->paragraphs(2, true),
            'season' => $this->faker->randomElement($seasons),
            'year' => $year,
            'theme' => $this->faker->randomElement($themes),
            'cover_image' => 'https://picsum.photos/800/600?random=' . $this->faker->numberBetween(1, 1000),
            'is_published' => $this->faker->boolean(70), // 70% chance of being published
            'launch_date' => $launchDate,
        ];
    }
}
