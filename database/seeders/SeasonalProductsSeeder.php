<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Collection;

class SeasonalProductsSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing products
        Product::truncate();

        // Get collections
        $jesenja = Collection::where('name', 'Jesenja Kolekcija 2024')->first();
        $zimska = Collection::where('name', 'Zimska Kolekcija 2024')->first();
        $prolecna = Collection::where('name', 'Prolećna Kolekcija 2024')->first();
        $letnja = Collection::where('name', 'Letnja Kolekcija 2024')->first();

        // Jesenja Kolekcija - Autumn Collection
        if ($jesenja) {
            $jesenjaProducts = [
                [
                    'name' => 'Jesenji Džemper od Merino Vune',
                    'description' => 'Mekani džemper od 100% merino vune u toplim jesenjim tonovima. Savršen za hladnije dane, kombinuje udobnost sa elegantnim dizajnom.',
                    'sku' => 'JES-DZEM-001',
                    'price' => 89.99,
                    'category' => 'Džemperi',
                    'size' => 'M',
                    'color' => 'Kestenjasta',
                    'material' => '100% Merino vuna',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=600&h=800&fit=crop&sat=-30&hue=20&sepia=25',
                        'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=600&h=800&fit=crop&sat=-30&hue=20&sepia=25'
                    ]),
                    'stock_quantity' => 25,
                    'is_available' => true,
                    'collection_id' => $jesenja->id,
                ],
                [
                    'name' => 'Jesenja Kožna Jakna',
                    'description' => 'Autentična kožna jakna u jesenjim tonovima. Klasičan krojevi sa modernim detaljima, idealna za svakodnevno nošenje.',
                    'sku' => 'JES-JAK-002',
                    'price' => 199.99,
                    'category' => 'Jakne',
                    'size' => 'L',
                    'color' => 'Tamno braon',
                    'material' => '100% Prirodna koža',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&h=800&fit=crop&sat=-30&hue=20&sepia=25',
                        'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=600&h=800&fit=crop&sat=-30&hue=20&sepia=25'
                    ]),
                    'stock_quantity' => 15,
                    'is_available' => true,
                    'collection_id' => $jesenja->id,
                ],
                [
                    'name' => 'Jesenje Pantalone od Tvitida',
                    'description' => 'Elegantne pantalone od kvalitetnog tvitida u jesenjim bojama. Savršene za posao i posebne prilike.',
                    'sku' => 'JES-PAN-003',
                    'price' => 129.99,
                    'category' => 'Pantalone',
                    'size' => 'S',
                    'color' => 'Olive zelena',
                    'material' => '95% Vuna, 5% Elastan',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=600&h=800&fit=crop&sat=-30&hue=20&sepia=25',
                        'https://images.unsplash.com/photo-1506629905607-0b2b2b2b2b2b?w=600&h=800&fit=crop&sat=-30&hue=20&sepia=25'
                    ]),
                    'stock_quantity' => 20,
                    'is_available' => true,
                    'collection_id' => $jesenja->id,
                ],
                [
                    'name' => 'Jesenja Haljina od Šifona',
                    'description' => 'Romantična haljina od laganog šifona u jesenjim tonovima. Savršena za večernje izlaske i posebne prilike.',
                    'sku' => 'JES-HAL-004',
                    'price' => 159.99,
                    'category' => 'Haljine',
                    'size' => 'M',
                    'color' => 'Bordo',
                    'material' => '100% Šifon',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=600&h=800&fit=crop&sat=-30&hue=20&sepia=25',
                        'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=600&h=800&fit=crop&sat=-30&hue=20&sepia=25'
                    ]),
                    'stock_quantity' => 18,
                    'is_available' => true,
                    'collection_id' => $jesenja->id,
                ],
            ];

            foreach ($jesenjaProducts as $product) {
                Product::create($product);
            }
        }

        // Zimska Kolekcija - Winter Collection
        if ($zimska) {
            $zimskaProducts = [
                [
                    'name' => 'Zimski Kaput od Kamgorna',
                    'description' => 'Luksuzni zimski kaput od kamgorna u klasičnom kroju. Topao, elegantan i savršen za hladne zimske dane.',
                    'sku' => 'ZIM-KAP-001',
                    'price' => 299.99,
                    'category' => 'Kaputi',
                    'size' => 'L',
                    'color' => 'Crna',
                    'material' => '100% Kamgorn',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=600&h=800&fit=crop&sat=-40&hue=15&sepia=30',
                        'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&h=800&fit=crop&sat=-40&hue=15&sepia=30'
                    ]),
                    'stock_quantity' => 12,
                    'is_available' => true,
                    'collection_id' => $zimska->id,
                ],
                [
                    'name' => 'Zimska Haljina od Baršuna',
                    'description' => 'Elegantna zimska haljina od baršuna sa dugim rukavima. Savršena za svečane prilike i zimsku eleganciju.',
                    'sku' => 'ZIM-HAL-002',
                    'price' => 189.99,
                    'category' => 'Haljine',
                    'size' => 'M',
                    'color' => 'Tamno plava',
                    'material' => '100% Baršun',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=600&h=800&fit=crop&sat=-40&hue=15&sepia=30',
                        'https://images.unsplash.com/photo-1551232864-3f0890e580d9?w=600&h=800&fit=crop&sat=-40&hue=15&sepia=30'
                    ]),
                    'stock_quantity' => 16,
                    'is_available' => true,
                    'collection_id' => $zimska->id,
                ],
                [
                    'name' => 'Zimski Pulover od Kašmira',
                    'description' => 'Mekani pulover od 100% kašmira u zimskim tonovima. Luksuzan, topao i neobično udoban za hladne dane.',
                    'sku' => 'ZIM-PUL-003',
                    'price' => 249.99,
                    'category' => 'Puloveri',
                    'size' => 'S',
                    'color' => 'Siva',
                    'material' => '100% Kašmir',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=600&h=800&fit=crop&sat=-40&hue=15&sepia=30',
                        'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=600&h=800&fit=crop&sat=-40&hue=15&sepia=30'
                    ]),
                    'stock_quantity' => 22,
                    'is_available' => true,
                    'collection_id' => $zimska->id,
                ],
                [
                    'name' => 'Zimske Pantalone od Vune',
                    'description' => 'Tople zimskie pantalone od kvalitetne vune. Elegantne i udobne, savršene za posao i svakodnevno nošenje.',
                    'sku' => 'ZIM-PAN-004',
                    'price' => 139.99,
                    'category' => 'Pantalone',
                    'size' => 'L',
                    'color' => 'Tamno siva',
                    'material' => '90% Vuna, 10% Elastan',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=600&h=800&fit=crop&sat=-40&hue=15&sepia=30',
                        'https://images.unsplash.com/photo-1506629905607-0b2b2b2b2b2b?w=600&h=800&fit=crop&sat=-40&hue=15&sepia=30'
                    ]),
                    'stock_quantity' => 19,
                    'is_available' => true,
                    'collection_id' => $zimska->id,
                ],
            ];

            foreach ($zimskaProducts as $product) {
                Product::create($product);
            }
        }

        // Prolećna Kolekcija - Spring Collection
        if ($prolecna) {
            $prolecnaProducts = [
                [
                    'name' => 'Prolećna Haljina od Pamuka',
                    'description' => 'Sveža prolećna haljina od 100% pamuka u živim bojama. Lagana, udobna i savršena za tople prolećne dane.',
                    'sku' => 'PRO-HAL-001',
                    'price' => 79.99,
                    'category' => 'Haljine',
                    'size' => 'M',
                    'color' => 'Ružičasta',
                    'material' => '100% Pamuk',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=600&h=800&fit=crop&sat=-20&hue=30&sepia=10',
                        'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=600&h=800&fit=crop&sat=-20&hue=30&sepia=10'
                    ]),
                    'stock_quantity' => 28,
                    'is_available' => true,
                    'collection_id' => $prolecna->id,
                ],
                [
                    'name' => 'Prolećni Bluz od Lana',
                    'description' => 'Elegantni bluz od prirodnog lana u prolećnim tonovima. Provetravan, udoban i savršen za tople dane.',
                    'sku' => 'PRO-BLU-002',
                    'price' => 69.99,
                    'category' => 'Bluzevi',
                    'size' => 'S',
                    'color' => 'Svetlo zelena',
                    'material' => '100% Lan',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1551232864-3f0890e580d9?w=600&h=800&fit=crop&sat=-20&hue=30&sepia=10',
                        'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=600&h=800&fit=crop&sat=-20&hue=30&sepia=10'
                    ]),
                    'stock_quantity' => 24,
                    'is_available' => true,
                    'collection_id' => $prolecna->id,
                ],
                [
                    'name' => 'Prolećne Pantalone od Denima',
                    'description' => 'Lagane prolećne pantalone od mekanog denima. Savršene za svakodnevno nošenje i prolećne šetnje.',
                    'sku' => 'PRO-PAN-003',
                    'price' => 89.99,
                    'category' => 'Pantalone',
                    'size' => 'L',
                    'color' => 'Svetlo plava',
                    'material' => '98% Pamuk, 2% Elastan',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=600&h=800&fit=crop&sat=-20&hue=30&sepia=10',
                        'https://images.unsplash.com/photo-1506629905607-0b2b2b2b2b2b?w=600&h=800&fit=crop&sat=-20&hue=30&sepia=10'
                    ]),
                    'stock_quantity' => 26,
                    'is_available' => true,
                    'collection_id' => $prolecna->id,
                ],
                [
                    'name' => 'Prolećni Džemper od Katuna',
                    'description' => 'Lagani prolećni džemper od katuna u svežim bojama. Savršen za prelazne dane između zime i leta.',
                    'sku' => 'PRO-DZEM-004',
                    'price' => 59.99,
                    'category' => 'Džemperi',
                    'size' => 'M',
                    'color' => 'Žuta',
                    'material' => '100% Katun',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=600&h=800&fit=crop&sat=-20&hue=30&sepia=10',
                        'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=600&h=800&fit=crop&sat=-20&hue=30&sepia=10'
                    ]),
                    'stock_quantity' => 30,
                    'is_available' => true,
                    'collection_id' => $prolecna->id,
                ],
            ];

            foreach ($prolecnaProducts as $product) {
                Product::create($product);
            }
        }

        // Letnja Kolekcija - Summer Collection
        if ($letnja) {
            $letnjaProducts = [
                [
                    'name' => 'Letnja Haljina od Viskose',
                    'description' => 'Lagana letnja haljina od viskoze u živim letnjim bojama. Provetravana, udobna i savršena za tople letnje dane.',
                    'sku' => 'LET-HAL-001',
                    'price' => 69.99,
                    'category' => 'Haljine',
                    'size' => 'S',
                    'color' => 'Koralna',
                    'material' => '100% Viskosa',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=600&h=800&fit=crop&sat=-10&hue=40&sepia=5',
                        'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=600&h=800&fit=crop&sat=-10&hue=40&sepia=5'
                    ]),
                    'stock_quantity' => 32,
                    'is_available' => true,
                    'collection_id' => $letnja->id,
                ],
                [
                    'name' => 'Letnji Top od Pamuka',
                    'description' => 'Lagani letnji top od 100% pamuka u živim bojama. Savršen za plažu, grad i letnje večeri.',
                    'sku' => 'LET-TOP-002',
                    'price' => 39.99,
                    'category' => 'Topovi',
                    'size' => 'M',
                    'color' => 'Tirkizna',
                    'material' => '100% Pamuk',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1551232864-3f0890e580d9?w=600&h=800&fit=crop&sat=-10&hue=40&sepia=5',
                        'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=600&h=800&fit=crop&sat=-10&hue=40&sepia=5'
                    ]),
                    'stock_quantity' => 35,
                    'is_available' => true,
                    'collection_id' => $letnja->id,
                ],
                [
                    'name' => 'Letnje Šorts od Lana',
                    'description' => 'Udobni letnji šorts od prirodnog lana. Provetravani, lagani i savršeni za tople letnje dane.',
                    'sku' => 'LET-SOR-003',
                    'price' => 49.99,
                    'category' => 'Šorts',
                    'size' => 'L',
                    'color' => 'Bež',
                    'material' => '100% Lan',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=600&h=800&fit=crop&sat=-10&hue=40&sepia=5',
                        'https://images.unsplash.com/photo-1506629905607-0b2b2b2b2b2b?w=600&h=800&fit=crop&sat=-10&hue=40&sepia=5'
                    ]),
                    'stock_quantity' => 28,
                    'is_available' => true,
                    'collection_id' => $letnja->id,
                ],
                [
                    'name' => 'Letnja Košulja od Katuna',
                    'description' => 'Lagana letnja košulja od katuna u svetlim tonovima. Savršena za posao i neformalne prilike.',
                    'sku' => 'LET-KOS-004',
                    'price' => 79.99,
                    'category' => 'Košulje',
                    'size' => 'M',
                    'color' => 'Bela',
                    'material' => '100% Katun',
                    'images' => json_encode([
                        'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=600&h=800&fit=crop&sat=-10&hue=40&sepia=5',
                        'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=600&h=800&fit=crop&sat=-10&hue=40&sepia=5'
                    ]),
                    'stock_quantity' => 24,
                    'is_available' => true,
                    'collection_id' => $letnja->id,
                ],
            ];

            foreach ($letnjaProducts as $product) {
                Product::create($product);
            }
        }

        $this->command->info('Seasonal products created successfully!');
    }
}