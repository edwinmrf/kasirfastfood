<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('menus')
            ->orderBy('name')
            ->get();

        return view('admin.kategori', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ]);

        Category::create($validated);

        return redirect()
            ->route('admin.kategori')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
        ]);

        $category->update($validated);

        return redirect()
            ->route('admin.kategori')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $menuCount = $category->menus()->count();

        if ($menuCount > 0) {
            return redirect()
                ->route('admin.kategori')
                ->with(
                    'error',
                    "Kategori tidak dapat dihapus. Kategori {$category->name} masih memiliki {$menuCount} menu terkait. Pindahkan atau hapus menu tersebut terlebih dahulu sebelum menghapus kategori."
                );
        }

        $category->delete();

        return redirect()
            ->route('admin.kategori')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
