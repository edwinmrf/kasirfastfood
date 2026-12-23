<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MenuManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_menu_and_it_is_persisted(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->post('/admin/menu', [
                'category_id' => $category->id,
                'name' => 'Classic Burger',
                'description' => 'Burger daging sapi',
                'price' => 25000,
                'is_available' => 1,
            ])
            ->assertRedirect(route('admin.menu'))
            ->assertSessionHas('success', 'Menu berhasil ditambahkan.');

        $this->assertDatabaseHas('menus', [
            'category_id' => $category->id,
            'name' => 'Classic Burger',
            'price' => 25000,
            'is_available' => true,
        ]);
    }

    public function test_menu_with_order_history_cannot_be_deleted(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        $menu = Menu::factory()->create();
        $order = Order::factory()->create();
        $detail = OrderDetail::factory()->create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
        ]);

        $this->actingAs($admin)
            ->delete("/admin/menu/{$menu->id}")
            ->assertRedirect(route('admin.menu'))
            ->assertSessionHas(
                'error',
                'Menu tidak dapat dihapus karena sudah tercatat pada transaksi.'
            );

        $this->assertModelExists($menu);
        $this->assertModelExists($detail);
    }

    public function test_menu_page_renders_persisted_menu_data(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        $category = Category::factory()->create(['name' => 'Saved Category']);
        Menu::factory()->create([
            'category_id' => $category->id,
            'name' => 'Saved Menu Item',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.menu'))
            ->assertOk()
            ->assertSee('Saved Menu Item')
            ->assertSee('Saved Category');
    }

    public function test_admin_can_search_menu_by_name_category_or_description(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        $category = Category::factory()->create(['name' => 'Burger']);
        Menu::factory()->create([
            'category_id' => $category->id,
            'name' => 'Classic Burger',
            'description' => 'Daging sapi',
        ]);
        Menu::factory()->create([
            'category_id' => $category->id,
            'name' => 'Cheese Fries',
            'description' => 'Kentang keju',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.menu', ['search' => 'Daging sapi']))
            ->assertOk()
            ->assertSee('Classic Burger')
            ->assertDontSee('Cheese Fries');
    }

    public function test_edit_menu_form_is_prefilled_from_database(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        $category = Category::factory()->create();
        $menu = Menu::factory()->create([
            'category_id' => $category->id,
            'name' => 'Editable Menu',
            'image' => 'menus/existing-image.png',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.menu.form', ['id' => $menu->id]))
            ->assertOk()
            ->assertSee('value="Editable Menu"', false)
            ->assertSee('menus/existing-image.png');
    }

    public function test_menu_form_keeps_presets_and_adds_upload_option(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.menu.form'))
            ->assertOk()
            ->assertSee('data-preset=', false)
            ->assertSee('name="image"', false)
            ->assertSee('Pilih Foto')
            ->assertDontSee('Format JPG atau PNG');
    }

    public function test_replacing_uploaded_menu_image_with_a_preset_removes_the_old_file(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        $category = Category::factory()->create();
        $menu = Menu::factory()->create([
            'category_id' => $category->id,
            'image' => 'menus/old-image.png',
        ]);
        Storage::disk('public')->put('menus/old-image.png', 'old image');

        $this->actingAs($admin)
            ->patch(route('admin.menu.update', $menu), [
                'category_id' => $category->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'is_available' => true,
                'image_preset' => '/assets/figma/cd8b1aab245e75a9.png',
            ])
            ->assertRedirect(route('admin.menu'));

        Storage::disk('public')->assertMissing('menus/old-image.png');
    }
}
