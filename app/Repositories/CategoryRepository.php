<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository
{
    public function getAll(int $userId): Collection
    {
        return Category::where('user_id', $userId)
            ->orWhereNull('user_id')
            ->orderBy('is_default', 'desc')
            ->orderBy('type', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    public function findByIdAndUser(int $id, int $userId): ?Category
    {
        return Category::where('id', $id)
            ->where(function($q) use ($userId) {
                $q->where('user_id', $userId)->orWhereNull('user_id');
            })->first();
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function update(Category $category, array $data): bool
    {
        return $category->update($data);
    }

    public function delete(Category $category): bool
    {
        return $category->delete();
    }
}
