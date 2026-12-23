<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    private const PRESET_IMAGES = [
        '/assets/figma/cd8b1aab245e75a9.png',
        '/assets/figma/134809930ba89a05.png',
        '/assets/figma/856f1ba621980e80.png',
        '/assets/figma/4b1f5aa26aa4c036.png',
    ];

    /**
     * Menampilkan daftar menu dengan search dan filter kategori.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $search = trim($validated['search'] ?? '');
        $categoryId = $validated['category'] ?? null;

        $menuQuery = Menu::with('category');

        // Search berdasarkan nama menu
        if ($search !== '') {
            $menuQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        // Filter berdasarkan kategori
        if ($categoryId) {
            $menuQuery->where('category_id', $categoryId);
        }

        // Pagination dan mempertahankan query filter
        $menus = $menuQuery
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        // Menyiapkan URL gambar
        $menus->getCollection()->each(function (Menu $menu): void {
            $menu->setAttribute(
                'image_url',
                $this->imageUrl($menu->image)
            );
        });

        $categories = Category::orderBy('name')->get();

        return view('admin.menu', compact(
            'menus',
            'categories',
            'search',
            'categoryId'
        ));
    }

    public function create(Request $request): View
    {
        $menu = $request->filled('id')
            ? Menu::findOrFail($request->integer('id'))
            : new Menu;

        return view('admin.menu-form', [
            'menu' => $menu,
            'categories' => Category::orderBy('name')->get(),
            'formAction' => $menu->exists
                ? route('admin.menu.update', $menu)
                : route('admin.menu.store'),
            'formMethod' => $menu->exists ? 'PATCH' : 'POST',
            'imagePreset' => str_starts_with((string) $menu->image, '/assets/')
                ? $menu->image
                : ($menu->exists ? '' : self::PRESET_IMAGES[0]),
            'previewImage' => $this->imageUrl($menu->image),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedMenuData($request);
        $image = $this->storeImage($request);

        if ($request->hasFile('image') && ! is_string($image)) {
            return back()
                ->withErrors(['image' => 'Foto menu gagal disimpan. Silakan coba lagi.'])
                ->withInput();
        }

        $validated['image'] = $image ?: ($validated['image_preset'] ?? null);
        unset($validated['image_preset']);

        try {
            Menu::create($validated);
        } catch (QueryException $exception) {
            if (is_string($image)) {
                Storage::disk('public')->delete($image);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.menu')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $this->validatedMenuData($request);
        $newImage = $this->storeImage($request);

        if ($request->hasFile('image') && ! is_string($newImage)) {
            return back()
                ->withErrors(['image' => 'Foto menu gagal disimpan. Silakan coba lagi.'])
                ->withInput();
        }

        $oldImage = $menu->image;
        $imagePreset = $validated['image_preset'] ?? null;

        $validated['image'] = is_string($newImage)
            ? $newImage
            : ($imagePreset ?? $oldImage);

        unset($validated['image_preset']);

        try {
            $menu->update($validated);
        } catch (QueryException $exception) {
            if (is_string($newImage)) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }

        $imageWasReplaced = is_string($newImage) || $imagePreset !== null;

        if ($imageWasReplaced && $oldImage && ! str_starts_with($oldImage, '/assets/')) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.menu')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $image = $menu->image;

        $deleted = DB::transaction(function () use ($menu): bool {
            $lockedMenu = Menu::whereKey($menu->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedMenu->orderDetails()->exists()) {
                return false;
            }

            $lockedMenu->delete();

            return true;
        });

        if (! $deleted) {
            return redirect()->route('admin.menu')->with(
                'error',
                'Menu tidak dapat dihapus karena sudah tercatat pada transaksi.'
            );
        }

        if ($image && ! str_starts_with($image, '/assets/')) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('admin.menu')
            ->with('success', 'Menu berhasil dihapus.');
    }

    /**
     * Validasi data menu.
     *
     * @return array<string, mixed>
     */
    private function validatedMenuData(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'integer', 'min:500', 'max:1000000000'],
            'is_available' => ['required', 'boolean'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'extensions:jpg,jpeg,png,webp',
                'max:3072',
            ],
            'image_preset' => [
                'nullable',
                'string',
                Rule::in(self::PRESET_IMAGES),
            ],
        ]);
    }

    private function storeImage(Request $request): string|false|null
    {
        return $request->file('image')?->store('menus', 'public');
    }

    private function imageUrl(?string $image): string
    {
        if (! $image) {
            return asset(self::PRESET_IMAGES[0]);
        }

        return str_starts_with($image, '/assets/')
            ? $image
            : Storage::disk('public')->url($image);
    }
}
