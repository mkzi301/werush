<?php

declare(strict_types=1);

namespace App\Domains\Shop\Repositories\Contracts;

use App\Domains\Shop\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryRepositoryInterface
{
    public function findById(int $id): ?Category;

    public function findBySlug(string $slug): ?Category;

    public function allActive(): Collection;

    public function topLevel(): Collection;

    public function countAll(): int;
}
