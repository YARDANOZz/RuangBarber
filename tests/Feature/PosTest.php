<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Product $groomingA;

    private Product $groomingB;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('username', 'admin')->firstOrFail();
        $grooming = Product::grooming()->orderBy('id_product')->get();
        $this->groomingA = $grooming[2];
        $this->groomingB = $grooming[0];
    }

    public function test_checkout_creates_sale_details_and_stock_movement(): void
    {
        $stockA = $this->groomingA->current_stock;
        $stockB = $this->groomingB->current_stock;

        $priceA = (float) $this->groomingA->selling_price;
        $priceB = (float) $this->groomingB->selling_price;
        $total = 2 * $priceA + 1 * $priceB;
        $payment = ceil($total / 50000) * 50000;

        $response = $this->actingAs($this->admin)->postJson('/pos/checkout', [
            'items' => [
                ['product_id' => $this->groomingA->id_product, 'quantity' => 2],
                ['product_id' => $this->groomingB->id_product, 'quantity' => 1],
            ],
            'payment_amount' => $payment,
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        $sale = Sale::with('details')->latest('id_sale')->firstOrFail();

        $this->assertSame($this->admin->id_user, $sale->id_user);
        $this->assertSame($total, (float) $sale->total_amount);
        $this->assertSame($payment, (float) $sale->payment_amount);
        $this->assertSame($payment - $total, (float) $sale->change_amount);
        $this->assertCount(2, $sale->details);

        $detailA = $sale->details->firstWhere('id_product', $this->groomingA->id_product);
        $this->assertSame(2, $detailA->quantity);
        $this->assertSame($priceA, (float) $detailA->selling_price);
        $this->assertSame(2 * $priceA, (float) $detailA->subtotal);

        $this->assertSame($stockA - 2, $this->groomingA->fresh()->current_stock);
        $this->assertSame($stockB - 1, $this->groomingB->fresh()->current_stock);

        $this->assertDatabaseHas('stock_movements', [
            'id_product' => $this->groomingA->id_product,
            'id_user' => $this->admin->id_user,
            'movement_type' => 'penjualan',
            'quantity' => 2,
            'reference_type' => 'penjualan',
            'reference_id' => $sale->id_sale,
        ]);

        $response->assertJsonPath('sale_id', $sale->id_sale);

        $this->actingAs($this->admin)->get('/sales/'.$sale->id_sale)->assertOk()->assertSee($sale->code);
        $this->actingAs($this->admin)->get('/sales/'.$sale->id_sale.'/receipt')->assertOk()->assertSee($sale->code);
    }

    public function test_checkout_accepts_form_submission_and_redirects_to_receipt(): void
    {
        $price = (float) $this->groomingA->selling_price;

        $response = $this->actingAs($this->admin)->post('/pos/checkout', [
            'items' => [
                ['product_id' => $this->groomingA->id_product, 'quantity' => 1],
            ],
            'payment_amount' => $price,
        ]);

        $sale = Sale::latest('id_sale')->firstOrFail();
        $response->assertRedirect(route('sales.receipt', $sale));
        $this->assertSame(0.0, (float) $sale->change_amount);
    }

    public function test_sale_rejects_insufficient_payment(): void
    {
        $price = (float) $this->groomingA->selling_price;
        $stock = $this->groomingA->current_stock;

        $response = $this->actingAs($this->admin)->postJson('/pos/checkout', [
            'items' => [
                ['product_id' => $this->groomingA->id_product, 'quantity' => 1],
            ],
            'payment_amount' => $price - 1000,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('payment_amount');
        $this->assertSame(0, Sale::count());
        $this->assertSame($stock, $this->groomingA->fresh()->current_stock);
    }

    public function test_sale_rejects_quantity_exceeding_stock_and_never_makes_stock_negative(): void
    {
        $stock = $this->groomingA->current_stock;

        $response = $this->actingAs($this->admin)->postJson('/pos/checkout', [
            'items' => [
                ['product_id' => $this->groomingA->id_product, 'quantity' => $stock + 1],
            ],
            'payment_amount' => 999999999,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('items');
        $this->assertSame(0, Sale::count());
        $this->assertSame($stock, $this->groomingA->fresh()->current_stock);
        $this->assertSame(0, StockMovement::where('movement_type', 'penjualan')->count());
    }

    public function test_sale_rejects_operational_product(): void
    {
        $operational = Product::operational()->firstOrFail();

        $response = $this->actingAs($this->admin)->postJson('/pos/checkout', [
            'items' => [
                ['product_id' => $operational->id_product, 'quantity' => 1],
            ],
            'payment_amount' => 100000,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('items');
        $this->assertSame(0, Sale::count());
    }

    public function test_sale_rejects_inactive_product(): void
    {
        $this->groomingA->update(['status' => 'inactive']);
        $stock = $this->groomingA->current_stock;

        $response = $this->actingAs($this->admin)->postJson('/pos/checkout', [
            'items' => [
                ['product_id' => $this->groomingA->id_product, 'quantity' => 1],
            ],
            'payment_amount' => 999999999,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('items');
        $this->assertSame($stock, $this->groomingA->fresh()->current_stock);
    }

    public function test_sale_requires_non_empty_cart(): void
    {
        $this->actingAs($this->admin)->postJson('/pos/checkout', [
            'items' => [],
            'payment_amount' => 50000,
        ])->assertStatus(422)->assertJsonValidationErrors('items');
    }

    public function test_price_snapshot_is_preserved_when_product_price_changes(): void
    {
        $oldPrice = (float) $this->groomingA->selling_price;

        $this->actingAs($this->admin)->post('/pos/checkout', [
            'items' => [
                ['product_id' => $this->groomingA->id_product, 'quantity' => 1],
            ],
            'payment_amount' => $oldPrice,
        ])->assertRedirect();

        $sale = Sale::with('details')->latest('id_sale')->firstOrFail();
        $this->groomingA->update(['selling_price' => $oldPrice + 5000]);

        $this->assertSame($oldPrice, (float) $sale->details->first()->selling_price);
        $this->assertSame($oldPrice, (float) $sale->fresh()->total_amount);
    }

    public function test_pos_and_sales_history_pages_render(): void
    {
        $price = (float) $this->groomingA->selling_price;
        $this->actingAs($this->admin)->post('/pos/checkout', [
            'items' => [
                ['product_id' => $this->groomingA->id_product, 'quantity' => 1],
            ],
            'payment_amount' => $price,
        ]);

        $sale = Sale::latest('id_sale')->firstOrFail();

        $this->actingAs($this->admin)->get('/pos')->assertOk()->assertSee($this->groomingA->product_name);
        $this->actingAs($this->admin)->get('/pos')->assertDontSee('data-name="Disposable Neck Paper Rolls"', false);
        $this->actingAs($this->admin)->get('/sales')->assertOk()->assertSee($sale->code);
        $this->actingAs($this->admin)->get('/sales?search='.$sale->code)->assertOk()->assertSee($sale->code);
    }
}
