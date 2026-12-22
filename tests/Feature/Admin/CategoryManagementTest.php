<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_category_and_it_is_persisted(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->post('/admin/kategori', ['name' => 'Dessert'])
            ->assertRedirect('/admin/kategori')
            ->assertSessionHas('success', 'Kategori berhasil ditambahkan.');

        $this->assertDatabaseHas('categories', ['name' => 'Dessert']);
    }

    public function test_cashier_cannot_create_category(): void
    {
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);

        $this->actingAs($cashier)
            ->post('/admin/kategori', ['name' => 'Dessert'])
            ->assertForbidden();
    }

    public function test_category_page_renders_persisted_categories_and_menu_counts(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        $category = Category::factory()->create(['name' => 'Saved Category']);
        Menu::factory()->create(['category_id' => $category->id]);

        $this->actingAs($admin)
            ->get(route('admin.kategori'))
            ->assertOk()
            ->assertSee('Saved Category')
            ->assertSee('1 menu');
    }

    public function test_category_table_uses_number_name_count_and_actions_columns(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        Category::factory()->create(['name' => 'Makanan']);

        $this->actingAs($admin)
            ->get(route('admin.kategori'))
            ->assertOk()
            ->assertSee('Nama Kategori')
            ->assertSee('Jumlah Menu')
            ->assertSee('data-action="edit"', false)
            ->assertSee('data-action="delete"', false);
    }

    public function test_delete_category_button_is_not_disabled(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        $category = Category::factory()->create(['name' => 'Minuman']);

        $this->actingAs($admin)
            ->get(route('admin.kategori'))
            ->assertOk()
            ->assertSee('data-menu-count="0"', false)
            ->assertDontSee('disabled', false);
    }
}
