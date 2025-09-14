<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\Product;
use Illuminate\Database\Seeder;

class SimpleProductsSeeder extends Seeder
{
    public function run(): void
    {
        $collections = Collection::all();

        foreach ($collections as $collection) {
            // Create 2 products per collection
            for ($i = 1; $i <= 2; $i++) {
                Product::create([
                    'collection_id' => $collection->id,
                    'name' => $collection->season . ' Proizvod ' . $i,
                    'description' => 'Opis proizvoda za ' . $collection->season . ' kolekciju. Kvalitetan materijal i moderan dizajn.',
                    'sku' => strtoupper(substr($collection->season, 0, 3)) . '-PROD-' . $i,
                    'price' => 99.99 + ($i * 10),
                    'category' => 'Odeća',
                    'size' => 'M',
                    'color' => 'Crna',
                    'material' => 'Pamuk',
                    'images' => json_encode(['https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=400&h=600&fit=crop']),
                    'stock_quantity' => 20 + $i,
                    'is_available' => true,
                ]);
            }
        }

        $this->command->info('Created simple products for all collections!');
    }
}

