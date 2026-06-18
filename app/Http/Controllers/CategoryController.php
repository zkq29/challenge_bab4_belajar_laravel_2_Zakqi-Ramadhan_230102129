<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    // GET /categories
    public function index(): View
    {
        $categories = Category::withCount('products')
            ->orderBy('name')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    // GET /categories/create
    public function create(): View
    {
        return view('categories.create');
    }

    // POST /categories
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Category::create([
            'name'        => $request->name,
            'slug'        => $request->slug,
            'description' => $request->description,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('categories.index')
            ->with('success', "Kategori \"{$request->name}\" berhasil ditambahkan!");
    }

    // GET /categories/{category}
    public function show(Category $category): View
    {
        $category->loadCount('products');
        return view('categories.show', compact('category'));
    }

    // GET /categories/{category}/edit
    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    // PUT /categories/{category}
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update([
            'name'        => $request->name,
            'slug'        => $request->slug,
            'description' => $request->description,
            'is_active'   => $request->boolean('is_active', false),
        ]);

        return redirect()->route('categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil diperbarui!");
    }

    // DELETE /categories/{category}
    public function destroy(Category $category): RedirectResponse
    {
        // Constraint: tidak bisa hapus jika masih punya produk aktif
        $activeProductCount = $category->products()->where('status', 'active')->count();

        if ($activeProductCount > 0) {
            return redirect()->route('categories.index')
                ->with('error', "Kategori \"{$category->name}\" tidak dapat dihapus karena masih memiliki {$activeProductCount} produk aktif.");
        }

        $nama = $category->name;
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }
}
