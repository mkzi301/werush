<?php

declare(strict_types=1);

namespace App\Domains\Shop\Services;

use App\Domains\Shop\Models\Brand;
use App\Domains\Shop\Repositories\Contracts\BrandRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class BrandService
{
    public function __construct(
        private readonly BrandRepositoryInterface $brands,
    ) {}

    public function getAllActive(): Collection
    {
        return $this->brands->allActive();
    }

    public function getBrandBySlug(string $slug): ?Brand
    {
        return $this->brands->findBySlug($slug);
    }

    public function getBrandById(int $id): ?Brand
    {
        return $this->brands->findById($id);
    }

    public function getTotalCount(): int
    {
        return $this->brands->countAll();
    }
}
