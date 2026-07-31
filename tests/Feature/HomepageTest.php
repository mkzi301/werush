<?php

declare(strict_types=1);

use App\Domains\Shop\Models\Product;
use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Models\Brand;

test('homepage loads successfully with luxury theme elements', function () {
    $response = $this->get('/');

    $response->assertStatus(200);

    // Verify it doesn't contain default Laravel welcome indicators
    $response->assertDontSee('Documentation');
    $response->assertDontSee('Laravel Devs');

    // Verify it renders WeRush brand indicators
    $response->assertSee('WeRush');
    $response->assertSee('Luxury Fragrance House');
    $response->assertSee('The Art of Invisible Luxury');
    $response->assertSee('VIP Membership');
});
