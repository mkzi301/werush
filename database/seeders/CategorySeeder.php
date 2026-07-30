<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\Shop\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'             => 'Eau de Parfum',
                'slug'             => 'eau-de-parfum',
                'description'      => 'Rich and long-lasting fragrances with 15–20% perfume oil concentration. Perfect for evening wear and special occasions.',
                'meta_title'       => 'Eau de Parfum Fragrances | WeRush',
                'meta_description' => 'Explore our luxurious Eau de Parfum collection. Rich, long-lasting scents crafted for the discerning connoisseur.',
                'sort_order'       => 1,
                'is_active'        => true,
            ],
            [
                'name'             => 'Eau de Toilette',
                'slug'             => 'eau-de-toilette',
                'description'      => 'Lighter, refreshing fragrances with 5–15% perfume oil. Ideal for everyday wear and warmer climates.',
                'meta_title'       => 'Eau de Toilette | WeRush Luxury Fragrances',
                'meta_description' => 'Discover our Eau de Toilette range — light, fresh, and perfect for daily wear.',
                'sort_order'       => 2,
                'is_active'        => true,
            ],
            [
                'name'             => 'Parfum',
                'slug'             => 'parfum',
                'description'      => 'The purest form of fragrance with 20–30% perfume oil. A single application lasts all day.',
                'meta_title'       => 'Pure Parfum Collection | WeRush',
                'meta_description' => 'Our Parfum collection — the pinnacle of fragrance intensity and longevity.',
                'sort_order'       => 3,
                'is_active'        => true,
            ],
            [
                'name'             => 'Cologne',
                'slug'             => 'cologne',
                'description'      => 'Fresh and light fragrances with 2–4% perfume oil, perfect for a refreshing daily splash.',
                'meta_title'       => 'Cologne Collection | WeRush',
                'meta_description' => 'Explore our Cologne range — crisp, clean fragrances for every occasion.',
                'sort_order'       => 4,
                'is_active'        => true,
            ],
            [
                'name'             => 'Oud & Oriental',
                'slug'             => 'oud-oriental',
                'description'      => 'Deep, exotic fragrances centered around precious oud wood, amber, and spice. The heart of Middle Eastern perfumery.',
                'meta_title'       => 'Oud & Oriental Fragrances | WeRush',
                'meta_description' => 'Discover our Oud & Oriental collection — rich, deep, and utterly captivating.',
                'sort_order'       => 5,
                'is_active'        => true,
            ],
            [
                'name'             => 'Floral',
                'slug'             => 'floral',
                'description'      => 'Elegant bouquets of rose, jasmine, peony, and more. Timeless feminine fragrances for every mood.',
                'meta_title'       => 'Floral Fragrances | WeRush',
                'meta_description' => 'Our Floral collection celebrates nature\'s finest blooms in every bottle.',
                'sort_order'       => 6,
                'is_active'        => true,
            ],
            [
                'name'             => 'Woody & Musky',
                'slug'             => 'woody-musky',
                'description'      => 'Warm, grounding scents of sandalwood, cedar, vetiver, and musk. Sophisticated and enduring.',
                'meta_title'       => 'Woody & Musky Fragrances | WeRush',
                'meta_description' => 'Grounding woody and musky fragrances that leave a lasting impression.',
                'sort_order'       => 7,
                'is_active'        => true,
            ],
            [
                'name'             => 'Fresh & Aquatic',
                'slug'             => 'fresh-aquatic',
                'description'      => 'Crisp, clean fragrances inspired by sea breeze, citrus, and green notes.',
                'meta_title'       => 'Fresh & Aquatic Fragrances | WeRush',
                'meta_description' => 'Refreshing fresh and aquatic scents inspired by nature\'s purest elements.',
                'sort_order'       => 8,
                'is_active'        => true,
            ],
            [
                'name'             => 'Citrus & Aromatic',
                'slug'             => 'citrus-aromatic',
                'description'      => 'Vibrant, energizing fragrances built on lemon, bergamot, grapefruit, and herbal notes.',
                'meta_title'       => 'Citrus & Aromatic Fragrances | WeRush',
                'meta_description' => 'Lively citrus and aromatic fragrances that invigorate the senses.',
                'sort_order'       => 9,
                'is_active'        => true,
            ],
            [
                'name'             => 'Gift Sets',
                'slug'             => 'gift-sets',
                'description'      => 'Curated luxury fragrance gift sets for every occasion — birthdays, weddings, and celebrations.',
                'meta_title'       => 'Luxury Fragrance Gift Sets | WeRush',
                'meta_description' => 'The perfect gift for fragrance lovers — beautifully curated WeRush gift sets.',
                'sort_order'       => 10,
                'is_active'        => true,
            ],
        ];

        foreach ($categories as $data) {
            Category::firstOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
