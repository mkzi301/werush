<?php

declare(strict_types=1);

namespace App\Domains\Shop\Repositories\Contracts;

use App\Domains\Shop\Models\Brand;
use Illuminate\Database\Eloquent\Collection;

interface BrandRepositoryInterface
{
    public function findById(int $id): ?Brand;

    public function findBySlug(string $slug): ?Brand;

    public function allActive(): Collection;

    public function countAll(): int;
}
