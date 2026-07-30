<?php

declare(strict_types=1);

namespace App\Domains\Shop\Repositories;

use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function findById(int $id): ?Category
    {
        return Category::with(['children'])->find($id);
    }

    public function findBySlug(string $slug): ?Category
    {
        return Category::with(['children'])->where('slug', $slug)->first();
    }

    public function allActive(): Collection
    {
        return Category::active()
            ->ordered()
            ->with(['children' => fn ($q) => $q->active()->ordered()])
            ->get();
    }

    public function topLevel(): Collection
    {
        return Category::active()
            ->topLevel()
            ->ordered()
            ->with(['children' => fn ($q) => $q->active()->ordered()])
            ->get();
    }

    public function countAll(): int
    {
        return Category::count();
    }
}
