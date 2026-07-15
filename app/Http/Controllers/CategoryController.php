<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Exception;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService
    ) {}

    public function index(): View
    {
        $categories = $this->categoryService->getAll(Auth::id());
        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        try {
            $this->categoryService->create(Auth::id(), $request->validated());
            return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function show(int $id): View
    {
        try {
            $category = $this->categoryService->getCategory($id, Auth::id());
            return view('categories.show', compact('category'));
        } catch (Exception $e) {
            abort(404);
        }
    }

    public function edit(int $id): View
    {
        try {
            $category = $this->categoryService->getCategory($id, Auth::id());
            if ($category->is_default) {
                return redirect()->route('categories.index')->withErrors('Kategori bawaan sistem tidak boleh diedit.');
            }
            return view('categories.edit', compact('category'));
        } catch (Exception $e) {
            return redirect()->route('categories.index')->withErrors($e->getMessage());
        }
    }

    public function update(UpdateCategoryRequest $request, int $id): RedirectResponse
    {
        try {
            $this->categoryService->update($id, Auth::id(), $request->validated());
            return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->categoryService->delete($id, Auth::id());
            return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->route('categories.index')->withErrors($e->getMessage());
        }
    }
}
