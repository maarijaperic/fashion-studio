<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\Designer;
use Illuminate\Database\Seeder;

class SeasonalCollectionsSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first designer or create one if none exist
        $designer = Designer::first();
        if (!$designer) {
            $designer = Designer::create([
                'name' => 'Fashion Studio Design Team',
                'email' => 'design@fashionstudio.com',
                'bio' => 'Naš tim dizajnera stvara moderne i elegantne kolekcije za sve prilike.',
                'specialty' => 'Sezonske kolekcije',
                'website' => 'https://fashionstudio.com',
                'instagram' => '@fashionstudio',
                'is_active' => true,
            ]);
        }

        // Clear existing collections to start fresh
        Collection::truncate();

        // Create seasonal collections
        $collections = [
            [
                'designer_id' => $designer->id,
                'name' => 'Jesenja Kolekcija 2024',
                'description' => 'Ova jesenja kolekcija donosi tople tonove i udobne materijale savršene za hladnije dane. Kombinujemo klasične krojeve sa modernim detaljima, stvarajući elegantne komade koji su idealni za svakodnevno nošenje i posebne prilike.',
                'season' => 'Jesen',
                'year' => 2024,
                'theme' => 'Topli tonovi i udobnost',
                'cover_image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&h=600&fit=crop&sat=-40&hue=20&sepia=30',
                'is_published' => true,
                'launch_date' => now()->subDays(30),
            ],
            [
                'designer_id' => $designer->id,
                'name' => 'Zimska Kolekcija 2024',
                'description' => 'Zimska kolekcija karakteriše se luksuznim materijalima i sofisticiranim dizajnom. Uključuje tople kapute, elegantne haljine i udobne komade koji će vas držati toplim i stilski savršenim tokom cele zime.',
                'season' => 'Zima',
                'year' => 2024,
                'theme' => 'Luksuz i elegancija',
                'cover_image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=800&h=600&fit=crop&sat=-40&hue=20&sepia=30',
                'is_published' => true,
                'launch_date' => now()->subDays(60),
            ],
            [
                'designer_id' => $designer->id,
                'name' => 'Prolećna Kolekcija 2024',
                'description' => 'Prolećna kolekcija donosi sveže boje i lagane materijale koji simbolizuju novi početak. Svaki komad je dizajniran da odražava energiju i optimizam proleća, sa pažljivo odabranim detaljima koji čine svaki outfit posebnim.',
                'season' => 'Proleće',
                'year' => 2024,
                'theme' => 'Sveže boje i nova energija',
                'cover_image' => 'https://images.unsplash.com/photo-1551232864-3f0890e580d9?w=800&h=600&fit=crop&sat=-40&hue=20&sepia=30',
                'is_published' => true,
                'launch_date' => now()->subDays(90),
            ],
            [
                'designer_id' => $designer->id,
                'name' => 'Letnja Kolekcija 2024',
                'description' => 'Letnja kolekcija je savršena za tople dane i večernje izlaske. Koristimo lagane, provetravane materijale u živim bojama koje odražavaju radost i energiju leta. Svaki komad je dizajniran za maksimalnu udobnost i stil.',
                'season' => 'Leto',
                'year' => 2024,
                'theme' => 'Lagani materijali i žive boje',
                'cover_image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=800&h=600&fit=crop&sat=-40&hue=20&sepia=30',
                'is_published' => true,
                'launch_date' => now()->subDays(120),
            ],
        ];

        foreach ($collections as $collectionData) {
            Collection::create($collectionData);
        }

        $this->command->info('Created 4 seasonal collections with Serbian descriptions!');
    }
}
