<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\CategoryRepository;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Exception;

class CategoryService
{
    public function __construct(
        protected CategoryRepository $categoryRepository
    ) {}

    public function getAll(int $userId): Collection
    {
        return $this->categoryRepository->getAll($userId);
    }

    public function getCategory(int $id, int $userId): Category
    {
        $category = $this->categoryRepository->findByIdAndUser($id, $userId);
        if (!$category) {
            throw new Exception("Kategori tidak ditemukan atau Anda tidak memiliki akses.");
        }
        return $category;
    }

    public function create(int $userId, array $data): Category
    {
        $data['user_id'] = $userId;
        $data['is_default'] = false;
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : false;

        return $this->categoryRepository->create($data);
    }

    public function update(int $id, int $userId, array $data): Category
    {
        $category = $this->getCategory($id, $userId);

        if ($category->is_default) {
            throw new Exception("Kategori bawaan sistem tidak boleh diubah.");
        }

        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : false;

        $this->categoryRepository->update($category, $data);
        return $category->refresh();
    }

    public function delete(int $id, int $userId): bool
    {
        $category = $this->getCategory($id, $userId);

        if ($category->is_default) {
            throw new Exception("Kategori bawaan sistem tidak boleh dihapus.");
        }
        
        if ($category->incomes()->count() > 0 || $category->expenses()->count() > 0) {
            throw new Exception("Kategori tidak dapat dihapus karena sudah memiliki riwayat transaksi.");
        }

        return $this->categoryRepository->delete($category);
    }
}


