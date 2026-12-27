<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $kapster;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('username', 'admin')->firstOrFail();
        $this->kapster = User::where('username', 'kapster')->firstOrFail();
    }

    public function test_kapster_can_record_operational_usage_and_stock_decreases(): void
    {
        $product = Product::operational()->where('current_stock', '>', 2)->firstOrFail();
        $before = $product->current_stock;

        $response = $this->actingAs($this->kapster)->post('/operational-usage', [
            'product_id' => $product->id_product,
            'quantity' => 2,
            'notes' => 'Pemakaian pagi',
        ]);

        $response->assertRedirect(route('operational-usage.index'));
        $response->assertSessionHas('success');

        $this->assertSame($before - 2, $product->fresh()->current_stock);
        $this->assertDatabaseHas('stock_movements', [
            'id_product' => $product->id_product,
            'id_user' => $this->kapster->id_user,
            'movement_type' => 'keluar',
            'quantity' => 2,
            'reference_type' => 'operasional',
            'notes' => 'Pemakaian pagi',
        ]);
    }

    public function test_operational_usage_cannot_exceed_available_stock(): void
    {
        $product = Product::operational()->firstOrFail();
        $before = $product->current_stock;

        $response = $this->actingAs($this->kapster)->from('/operational-usage')->post('/operational-usage', [
            'product_id' => $product->id_product,
            'quantity' => $before + 1,
        ]);

        $response->assertSessionHasErrors('quantity');
        $this->assertSame($before, $product->fresh()->current_stock);
        $this->assertSame(0, StockMovement::where('reference_type', 'operasional')->count());
    }

    public function test_operational_usage_rejects_grooming_product(): void
    {
        $grooming = Product::grooming()->firstOrFail();

        $response = $this->actingAs($this->kapster)->from('/operational-usage')->post('/operational-usage', [
            'product_id' => $grooming->id_product,
            'quantity' => 1,
        ]);

        $response->assertSessionHasErrors('product_id');
        $this->assertSame(0, StockMovement::where('reference_type', 'operasional')->count());
        $this->assertSame($grooming->current_stock, $grooming->fresh()->current_stock);
    }

    public function test_operational_usage_rejects_inactive_product(): void
    {
        $product = Product::operational()->firstOrFail();
        $product->update(['status' => 'inactive']);
        $before = $product->current_stock;

        $response = $this->actingAs($this->kapster)->from('/operational-usage')->post('/operational-usage', [
            'product_id' => $product->id_product,
            'quantity' => 1,
        ]);

        $response->assertSessionHasErrors('product_id');
        $this->assertSame($before, $product->fresh()->current_stock);
    }

    public function test_operational_usage_requires_positive_quantity(): void
    {
        $product = Product::operational()->firstOrFail();

        $this->actingAs($this->kapster)->from('/operational-usage')->post('/operational-usage', [
            'product_id' => $product->id_product,
            'quantity' => 0,
        ])->assertSessionHasErrors('quantity');
    }

    public function test_kapster_usage_history_only_shows_own_movements(): void
    {
        $product = Product::operational()->where('current_stock', '>', 5)->firstOrFail();

        $this->actingAs($this->admin)->post('/operational-usage', [
            'product_id' => $product->id_product,
            'quantity' => 1,
            'notes' => 'CATATAN_ADMIN_RAHASIA',
        ])->assertRedirect();

        $this->actingAs($this->kapster)->post('/operational-usage', [
            'product_id' => $product->id_product,
            'quantity' => 1,
            'notes' => 'CATATAN_KAPSTER_SENDIRI',
        ])->assertRedirect();

        $this->actingAs($this->kapster)->get('/operational-usage')
            ->assertOk()
            ->assertSee('CATATAN_KAPSTER_SENDIRI')
            ->assertDontSee('CATATAN_ADMIN_RAHASIA');

        $this->actingAs($this->admin)->get('/operational-usage')
            ->assertOk()
            ->assertSee('CATATAN_KAPSTER_SENDIRI')
            ->assertSee('CATATAN_ADMIN_RAHASIA');
    }

    public function test_inventory_pages_and_filters_render(): void
    {
        $this->actingAs($this->admin)->get('/inventory')->assertOk()->assertSee('Produk Grooming');
        $this->actingAs($this->admin)->get('/inventory?type=operasional&stock=low')->assertOk();
        $this->actingAs($this->admin)->get('/inventory?stock=out')->assertOk();
        $this->actingAs($this->admin)->get('/inventory/movements?type=masuk')->assertOk();
        $this->actingAs($this->admin)->get('/inventory/movements?type=keluar')->assertOk();
        $this->actingAs($this->admin)->get('/inventory/movements?type=penjualan')->assertOk();

        $product = Product::firstOrFail();
        $this->actingAs($this->admin)->get('/inventory/'.$product->id_product)
            ->assertOk()
            ->assertSee($product->product_name);
    }

    public function test_kapster_can_browse_operational_items_without_admin_price(): void
    {
        $product = Product::operational()->firstOrFail();

        $this->actingAs($this->kapster)->get('/operational-items')
            ->assertOk()
            ->assertSee($product->product_name)
            ->assertDontSee('Rp');

        $this->actingAs($this->admin)->get('/operational-items')
            ->assertOk()
            ->assertSee($product->product_name);
    }

    public function test_stock_status_accessor_reflects_thresholds(): void
    {
        $product = new Product(['current_stock' => 0, 'minimum_stock' => 5]);
        $this->assertSame('out', $product->stock_status);

        $product->current_stock = 5;
        $this->assertSame('low', $product->stock_status);

        $product->current_stock = 6;
        $this->assertSame('normal', $product->stock_status);
    }
}
