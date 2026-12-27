<?php

namespace Tests\Feature;

use App\Models\Procurement;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcurementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Supplier $supplier;

    private Product $productA;

    private Product $productB;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('username', 'admin')->firstOrFail();
        $this->supplier = Supplier::firstOrFail();
        $operational = Product::operational()->orderBy('id_product')->get();
        $this->productA = $operational[0];
        $this->productB = $operational[1];
    }

    private function createProcurement(array $items, ?string $date = null): int
    {
        $this->actingAs($this->admin)->post('/procurements', [
            'id_supplier' => $this->supplier->id_supplier,
            'procurement_date' => $date ?? now()->toDateString(),
            'items' => $items,
        ])->assertRedirect();

        return Procurement::max('id_procurement');
    }

    public function test_creating_procurement_stores_details_without_changing_stock(): void
    {
        $stockBefore = $this->productA->current_stock;

        $id = $this->createProcurement([
            ['product_id' => $this->productA->id_product, 'ordered_quantity' => 10, 'purchase_price' => 41000],
            ['product_id' => $this->productB->id_product, 'ordered_quantity' => 4, 'purchase_price' => 37000],
        ]);

        $procurement = Procurement::with('details')->findOrFail($id);

        $this->assertSame(Procurement::STATUS_PENDING, $procurement->status);
        $this->assertNull($procurement->received_at);
        $this->assertSame($this->admin->id_user, $procurement->id_user);
        $this->assertCount(2, $procurement->details);
        $this->assertSame('41000.00', $procurement->details[0]->purchase_price);
        $this->assertSame(0, $procurement->details[0]->received_quantity);
        $this->assertSame($stockBefore, $this->productA->fresh()->current_stock);
        $this->assertSame(0, StockMovement::where('reference_type', 'pengadaan')->count());

        $this->actingAs($this->admin)->get('/procurements/'.$id)->assertOk()->assertSee($procurement->code);
        $this->actingAs($this->admin)->get('/procurements/'.$id.'/receive')->assertOk();
    }

    public function test_procurement_rejects_grooming_product(): void
    {
        $grooming = Product::grooming()->firstOrFail();

        $response = $this->actingAs($this->admin)->from('/procurements/create')->post('/procurements', [
            'id_supplier' => $this->supplier->id_supplier,
            'procurement_date' => now()->toDateString(),
            'items' => [
                ['product_id' => $grooming->id_product, 'ordered_quantity' => 2, 'purchase_price' => 50000],
            ],
        ]);

        $response->assertSessionHasErrors('items.0.product_id');
        $this->assertSame(0, Procurement::count());
    }

    public function test_procurement_requires_at_least_one_item(): void
    {
        $this->actingAs($this->admin)->from('/procurements/create')->post('/procurements', [
            'id_supplier' => $this->supplier->id_supplier,
            'procurement_date' => now()->toDateString(),
            'items' => [],
        ])->assertSessionHasErrors('items');
    }

    public function test_procurement_rejects_duplicate_product_rows(): void
    {
        $this->actingAs($this->admin)->from('/procurements/create')->post('/procurements', [
            'id_supplier' => $this->supplier->id_supplier,
            'procurement_date' => now()->toDateString(),
            'items' => [
                ['product_id' => $this->productA->id_product, 'ordered_quantity' => 2, 'purchase_price' => 10000],
                ['product_id' => $this->productA->id_product, 'ordered_quantity' => 3, 'purchase_price' => 10000],
            ],
        ])->assertSessionHasErrors('items.1.product_id');
    }

    public function test_partial_receiving_updates_stock_movements_and_status(): void
    {
        $stockA = $this->productA->current_stock;
        $stockB = $this->productB->current_stock;

        $id = $this->createProcurement([
            ['product_id' => $this->productA->id_product, 'ordered_quantity' => 10, 'purchase_price' => 41000],
            ['product_id' => $this->productB->id_product, 'ordered_quantity' => 4, 'purchase_price' => 37000],
        ]);

        $procurement = Procurement::with('details')->findOrFail($id);
        $detailA = $procurement->details->firstWhere('id_product', $this->productA->id_product);
        $detailB = $procurement->details->firstWhere('id_product', $this->productB->id_product);

        $response = $this->actingAs($this->admin)->post('/procurements/'.$id.'/receive', [
            'received' => [
                $detailA->id_procurement_detail => 4,
                $detailB->id_procurement_detail => 4,
            ],
        ]);

        $response->assertRedirect(route('procurements.show', $id));
        $response->assertSessionHas('success');

        $procurement->refresh();
        $this->assertSame(Procurement::STATUS_PARTIAL, $procurement->status);
        $this->assertNotNull($procurement->received_at);

        $this->assertSame($stockA + 4, $this->productA->fresh()->current_stock);
        $this->assertSame($stockB + 4, $this->productB->fresh()->current_stock);
        $this->assertSame(4, $detailA->fresh()->received_quantity);
        $this->assertSame(6, $detailA->fresh()->remaining_quantity);
        $this->assertSame(0, $detailB->fresh()->remaining_quantity);

        $movement = StockMovement::where('reference_type', 'pengadaan')
            ->where('reference_id', $id)
            ->where('id_product', $this->productA->id_product)
            ->firstOrFail();

        $this->assertSame('masuk', $movement->movement_type);
        $this->assertSame(4, $movement->quantity);
        $this->assertSame($this->admin->id_user, $movement->id_user);
        $this->assertStringContainsString($procurement->code, $movement->notes);
    }

    public function test_receiving_more_than_remaining_is_rejected(): void
    {
        $stockA = $this->productA->current_stock;

        $id = $this->createProcurement([
            ['product_id' => $this->productA->id_product, 'ordered_quantity' => 5, 'purchase_price' => 41000],
        ]);

        $procurement = Procurement::with('details')->findOrFail($id);
        $detail = $procurement->details->first();

        $this->actingAs($this->admin)->post('/procurements/'.$id.'/receive', [
            'received' => [$detail->id_procurement_detail => 6],
        ])->assertSessionHasErrors('received.'.$detail->id_procurement_detail);

        $this->assertSame(Procurement::STATUS_PENDING, $procurement->fresh()->status);
        $this->assertSame($stockA, $this->productA->fresh()->current_stock);
        $this->assertSame(0, StockMovement::where('reference_type', 'pengadaan')->count());
    }

    public function test_receiving_zero_quantities_is_rejected(): void
    {
        $id = $this->createProcurement([
            ['product_id' => $this->productA->id_product, 'ordered_quantity' => 5, 'purchase_price' => 41000],
        ]);

        $procurement = Procurement::with('details')->findOrFail($id);
        $detail = $procurement->details->first();

        $this->actingAs($this->admin)->post('/procurements/'.$id.'/receive', [
            'received' => [$detail->id_procurement_detail => 0],
        ])->assertSessionHasErrors('received');

        $this->assertSame(Procurement::STATUS_PENDING, $procurement->fresh()->status);
    }

    public function test_full_receiving_completes_procurement_and_blocks_further_receipt(): void
    {
        $stockA = $this->productA->current_stock;
        $stockB = $this->productB->current_stock;

        $id = $this->createProcurement([
            ['product_id' => $this->productA->id_product, 'ordered_quantity' => 6, 'purchase_price' => 41000],
            ['product_id' => $this->productB->id_product, 'ordered_quantity' => 3, 'purchase_price' => 37000],
        ]);

        $procurement = Procurement::with('details')->findOrFail($id);
        $detailA = $procurement->details->firstWhere('id_product', $this->productA->id_product);
        $detailB = $procurement->details->firstWhere('id_product', $this->productB->id_product);

        $this->actingAs($this->admin)->post('/procurements/'.$id.'/receive', [
            'received' => [
                $detailA->id_procurement_detail => 2,
                $detailB->id_procurement_detail => 0,
            ],
        ])->assertSessionHasNoErrors();

        $this->actingAs($this->admin)->post('/procurements/'.$id.'/receive', [
            'received' => [
                $detailA->id_procurement_detail => 4,
                $detailB->id_procurement_detail => 3,
            ],
        ])->assertRedirect(route('procurements.show', $id));

        $procurement->refresh();
        $this->assertTrue($procurement->isFullyReceived());
        $this->assertSame(Procurement::STATUS_RECEIVED, $procurement->status);
        $this->assertSame($stockA + 6, $this->productA->fresh()->current_stock);
        $this->assertSame($stockB + 3, $this->productB->fresh()->current_stock);
        $this->assertSame(3, StockMovement::where('reference_type', 'pengadaan')->where('reference_id', $id)->count());

        $this->actingAs($this->admin)->get('/procurements/'.$id.'/receive')
            ->assertRedirect(route('procurements.show', $id));

        $this->actingAs($this->admin)->post('/procurements/'.$id.'/receive', [
            'received' => [$detailA->id_procurement_detail => 1],
        ])->assertSessionHasErrors('received');

        $this->assertSame($stockA + 6, $this->productA->fresh()->current_stock);
    }

    public function test_product_with_unreceived_procurement_cannot_be_deleted(): void
    {
        $id = $this->createProcurement([
            ['product_id' => $this->productA->id_product, 'ordered_quantity' => 5, 'purchase_price' => 41000],
        ]);

        $this->actingAs($this->admin)
            ->delete('/master-data/operational-items/'.$this->productA->id_product)
            ->assertSessionHas('error');

        $this->assertNotSoftDeleted('products', ['id_product' => $this->productA->id_product]);

        $procurement = Procurement::with('details')->findOrFail($id);
        $detail = $procurement->details->first();
        $this->actingAs($this->admin)->post('/procurements/'.$id.'/receive', [
            'received' => [$detail->id_procurement_detail => 5],
        ])->assertSessionHasNoErrors();

        $this->actingAs($this->admin)
            ->delete('/master-data/operational-items/'.$this->productA->id_product)
            ->assertRedirect(route('operational-items.index'));
        $this->assertSoftDeleted('products', ['id_product' => $this->productA->id_product]);
    }

    public function test_procurement_index_filters_by_status_and_search(): void
    {
        $this->createProcurement([
            ['product_id' => $this->productA->id_product, 'ordered_quantity' => 5, 'purchase_price' => 41000],
        ]);

        $procurement = Procurement::firstOrFail();

        $this->actingAs($this->admin)->get('/procurements?status=menunggu_penerimaan')
            ->assertOk()
            ->assertSee($procurement->code);

        $this->actingAs($this->admin)->get('/procurements?status=diterima')
            ->assertOk()
            ->assertDontSee($procurement->code);
    }
}
