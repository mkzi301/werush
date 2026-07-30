<?php

declare(strict_types=1);

namespace App\Domains\Shop\Repositories;

use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Repositories\Contracts\BrandRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class BrandRepository implements BrandRepositoryInterface
{
    public function findById(int $id): ?Brand
    {
        return Brand::find($id);
    }

    public function findBySlug(string $slug): ?Brand
    {
        return Brand::where('slug', $slug)->first();
    }

    public function allActive(): Collection
    {
        return Brand::active()
            ->ordered()
            ->get();
    }

    public function countAll(): int
    {
        return Brand::count();
    }
}
