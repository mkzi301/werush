<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\Shop\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            [
                'name'        => 'Maison Noir',
                'slug'        => 'maison-noir',
                'description' => 'A Parisian fragrance house founded in 1923, celebrated for bold, unconventional compositions that challenge the boundaries of traditional perfumery.',
                'website_url' => 'https://maisonnoir.example.com',
                'is_active'   => true,
                'sort_order'  => 1,
            ],
            [
                'name'        => 'Aurore Lumière',
                'slug'        => 'aurore-lumiere',
                'description' => 'Inspired by the golden light of Provence, Aurore Lumière crafts sun-drenched fragrances using sustainably sourced botanical ingredients.',
                'website_url' => 'https://aurorelumiere.example.com',
                'is_active'   => true,
                'sort_order'  => 2,
            ],
            [
                'name'        => 'Velvet & Smoke',
                'slug'        => 'velvet-smoke',
                'description' => 'A London-based niche house known for its smoky, leathery compositions that evoke the atmosphere of a Victorian gentleman\'s club.',
                'website_url' => 'https://velvetandsmoke.example.com',
                'is_active'   => true,
                'sort_order'  => 3,
            ],
            [
                'name'        => 'Al Rashid Oud',
                'slug'        => 'al-rashid-oud',
                'description' => 'From the heart of Dubai, Al Rashid Oud sources the finest agarwood to create opulent oud-forward fragrances for royalty and connoisseurs.',
                'website_url' => 'https://alrashidoud.example.com',
                'is_active'   => true,
                'sort_order'  => 4,
            ],
            [
                'name'        => 'Crystalline',
                'slug'        => 'crystalline',
                'description' => 'A minimalist fragrance atelier producing transparent, precise compositions that strip away the unnecessary and celebrate purity.',
                'website_url' => 'https://crystalline.example.com',
                'is_active'   => true,
                'sort_order'  => 5,
            ],
            [
                'name'        => 'Sotto Voce',
                'slug'        => 'sotto-voce',
                'description' => 'An Italian perfume house dedicated to the art of the quiet, intimate fragrance — whispering rather than announcing.',
                'website_url' => 'https://sottovoce.example.com',
                'is_active'   => true,
                'sort_order'  => 6,
            ],
            [
                'name'        => 'Nocturne',
                'slug'        => 'nocturne',
                'description' => 'Fragrances designed for the night — rich, sensual, and deeply mysterious compositions that come alive after dark.',
                'website_url' => 'https://nocturne.example.com',
                'is_active'   => true,
                'sort_order'  => 7,
            ],
            [
                'name'        => 'Archipelago',
                'slug'        => 'archipelago',
                'description' => 'Inspired by remote island landscapes, Archipelago creates fresh, salty, and sun-warmed fragrances that transport you to the sea.',
                'website_url' => 'https://archipelago.example.com',
                'is_active'   => true,
                'sort_order'  => 8,
            ],
            [
                'name'        => 'Opus Florum',
                'slug'        => 'opus-florum',
                'description' => 'A botanical perfume house dedicated to the art of the floral — creating nuanced, layered garden compositions of unsurpassed elegance.',
                'website_url' => 'https://opusflorum.example.com',
                'is_active'   => true,
                'sort_order'  => 9,
            ],
            [
                'name'        => 'Terra Sancta',
                'slug'        => 'terra-sancta',
                'description' => 'Drawing inspiration from ancient trade routes, Terra Sancta blends rare resins, spices, and woods into meditative, timeless fragrances.',
                'website_url' => 'https://terrasancta.example.com',
                'is_active'   => true,
                'sort_order'  => 10,
            ],
            [
                'name'        => 'Galerie Privée',
                'slug'        => 'galerie-privee',
                'description' => 'An exclusive atelier producing strictly limited fragrance editions available only through curated luxury boutiques worldwide.',
                'website_url' => 'https://galerieprivee.example.com',
                'is_active'   => true,
                'sort_order'  => 11,
            ],
            [
                'name'        => 'Sakura & Stone',
                'slug'        => 'sakura-stone',
                'description' => 'A Japanese-Swiss collaboration house blending the delicate minimalism of Japanese aesthetics with Swiss precision in every bottle.',
                'website_url' => 'https://sakuraandstone.example.com',
                'is_active'   => true,
                'sort_order'  => 12,
            ],
            [
                'name'        => 'Iberian Spirit',
                'slug'        => 'iberian-spirit',
                'description' => 'Rooted in the sun-baked landscapes of Spain and Portugal, Iberian Spirit creates vibrant, passionate fragrances full of citrus and spice.',
                'website_url' => 'https://iberianspirit.example.com',
                'is_active'   => true,
                'sort_order'  => 13,
            ],
            [
                'name'        => 'Midnight Garden',
                'slug'        => 'midnight-garden',
                'description' => 'Inspired by the heightened sensory experience of a garden after dark, Midnight Garden captures blooms at their most intoxicating hour.',
                'website_url' => 'https://midnightgarden.example.com',
                'is_active'   => true,
                'sort_order'  => 14,
            ],
            [
                'name'        => 'Cendres d\'Or',
                'slug'        => 'cendres-dor',
                'description' => 'Named for golden ashes, this French niche house creates hauntingly beautiful compositions built on smoke, incense, and rare woods.',
                'website_url' => 'https://cendresodor.example.com',
                'is_active'   => true,
                'sort_order'  => 15,
            ],
        ];

        foreach ($brands as $data) {
            Brand::firstOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
