<?php

declare(strict_types=1);

namespace App\Domains\Shop\Services;

use App\Domains\Shop\Models\Category;
use App\Domains\Shop\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    public function __construct(
        private readonly CategoryRepositoryInterface $categories,
    ) {}

    public function getNavigationTree(): Collection
    {
        return $this->categories->topLevel();
    }

    public function getAllActive(): Collection
    {
        return $this->categories->allActive();
    }

    public function getCategoryBySlug(string $slug): ?Category
    {
        return $this->categories->findBySlug($slug);
    }

    public function getCategoryById(int $id): ?Category
    {
        return $this->categories->findById($id);
    }

    public function getTotalCount(): int
    {
        return $this->categories->countAll();
    }
}
