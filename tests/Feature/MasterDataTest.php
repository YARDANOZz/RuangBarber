<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Role;
use App\Models\Staff;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('username', 'admin')->firstOrFail();
    }

    public function test_admin_can_create_operational_item_with_initial_stock_movement(): void
    {
        $response = $this->actingAs($this->admin)->post('/master-data/operational-items', [
            'product_name' => 'Shaving Brush Baru',
            'category' => 'Alat Cukur',
            'unit' => 'Pcs',
            'description' => 'Kuas cukur sintetis.',
            'purchase_price' => 30000,
            'minimum_stock' => 3,
            'current_stock' => 12,
            'status' => 'active',
        ]);

        $response->assertRedirect(route('operational-items.index'));
        $response->assertSessionHas('success');

        $product = Product::where('product_name', 'Shaving Brush Baru')->firstOrFail();
        $this->assertSame('operasional', $product->product_type);
        $this->assertSame(12, $product->current_stock);
        $this->assertNull($product->selling_price);
        $this->assertDatabaseHas('stock_movements', [
            'id_product' => $product->id_product,
            'id_user' => $this->admin->id_user,
            'movement_type' => 'masuk',
            'quantity' => 12,
            'reference_type' => 'stok_awal',
        ]);
    }

    public function test_operational_item_validation_rejects_missing_fields(): void
    {
        $this->actingAs($this->admin)
            ->from('/master-data/operational-items/create')
            ->post('/master-data/operational-items', [])
            ->assertRedirect('/master-data/operational-items/create')
            ->assertSessionHasErrors(['product_name', 'unit', 'purchase_price', 'minimum_stock', 'current_stock', 'status']);
    }

    public function test_admin_can_update_operational_item_without_changing_stock(): void
    {
        $product = Product::operational()->firstOrFail();
        $originalStock = $product->current_stock;

        $response = $this->actingAs($this->admin)->put('/master-data/operational-items/'.$product->id_product, [
            'product_name' => 'Nama Baru Operasional',
            'category' => 'Kebersihan',
            'unit' => 'Botol',
            'purchase_price' => 50000,
            'minimum_stock' => 5,
            'current_stock' => 999,
            'status' => 'inactive',
        ]);

        $response->assertRedirect(route('operational-items.index'));
        $product->refresh();
        $this->assertSame('Nama Baru Operasional', $product->product_name);
        $this->assertSame('inactive', $product->status);
        $this->assertSame($originalStock, $product->current_stock);
    }

    public function test_operational_item_cannot_be_edited_through_grooming_route(): void
    {
        $product = Product::operational()->firstOrFail();

        $this->actingAs($this->admin)
            ->get('/master-data/grooming-products/'.$product->id_product.'/edit')
            ->assertNotFound();
    }

    public function test_admin_can_delete_operational_item_softly(): void
    {
        $product = Product::operational()->firstOrFail();

        $response = $this->actingAs($this->admin)->delete('/master-data/operational-items/'.$product->id_product);

        $response->assertRedirect(route('operational-items.index'));
        $this->assertSoftDeleted('products', ['id_product' => $product->id_product]);
    }

    public function test_admin_can_create_grooming_product_with_photo_and_initial_stock(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin)->post('/master-data/grooming-products', [
            'product_name' => 'Pomade Test',
            'category' => 'Hair Styling',
            'description' => 'Pomade untuk pengujian.',
            'unit' => 'Jar',
            'purchase_price' => 40000,
            'selling_price' => 80000,
            'minimum_stock' => 4,
            'current_stock' => 7,
            'status' => 'active',
            'photo' => UploadedFile::fake()->image('pomade.jpg', 400, 400),
        ]);

        $response->assertRedirect(route('grooming-products.index'));

        $product = Product::where('product_name', 'Pomade Test')->firstOrFail();
        $this->assertSame('grooming', $product->product_type);
        $this->assertSame('80000.00', $product->selling_price);
        $this->assertNotNull($product->photo);
        Storage::disk('public')->assertExists($product->photo);
        $this->assertDatabaseHas('stock_movements', [
            'id_product' => $product->id_product,
            'movement_type' => 'masuk',
            'quantity' => 7,
            'reference_type' => 'stok_awal',
        ]);
    }

    public function test_grooming_product_requires_selling_price(): void
    {
        $this->actingAs($this->admin)
            ->from('/master-data/grooming-products/create')
            ->post('/master-data/grooming-products', [
                'product_name' => 'Tanpa Harga Jual',
                'unit' => 'Jar',
                'purchase_price' => 40000,
                'minimum_stock' => 4,
                'current_stock' => 7,
                'status' => 'active',
            ])
            ->assertSessionHasErrors('selling_price');
    }

    public function test_admin_can_update_and_remove_grooming_product_photo(): void
    {
        Storage::fake('public');

        $product = Product::grooming()->firstOrFail();
        $product->update(['photo' => 'products/old.jpg']);
        Storage::disk('public')->put('products/old.jpg', 'file');

        $response = $this->actingAs($this->admin)->put('/master-data/grooming-products/'.$product->id_product, [
            'product_name' => 'Nama Produk Baru',
            'category' => 'Hair Care',
            'unit' => 'Botol',
            'purchase_price' => 41000,
            'selling_price' => 81000,
            'minimum_stock' => 5,
            'status' => 'active',
            'remove_photo' => 1,
        ]);

        $response->assertRedirect(route('grooming-products.index'));
        $product->refresh();
        $this->assertSame('Nama Produk Baru', $product->product_name);
        $this->assertNull($product->photo);
        Storage::disk('public')->assertMissing('products/old.jpg');
    }

    public function test_admin_can_crud_supplier(): void
    {
        $this->actingAs($this->admin)->post('/master-data/suppliers', [
            'supplier_name' => 'Pemasok Baru',
            'phone' => '0812-0000-0000',
            'email' => 'baru@example.com',
            'address' => 'Medan',
        ])->assertRedirect(route('suppliers.index'));

        $supplier = Supplier::where('supplier_name', 'Pemasok Baru')->firstOrFail();

        $this->actingAs($this->admin)->put('/master-data/suppliers/'.$supplier->id_supplier, [
            'supplier_name' => 'Pemasok Baru Updated',
            'phone' => '0812-1111-1111',
            'email' => 'baru2@example.com',
            'address' => 'Banda Aceh',
        ])->assertRedirect(route('suppliers.index'));

        $this->assertSame('Pemasok Baru Updated', $supplier->fresh()->supplier_name);

        $this->actingAs($this->admin)->delete('/master-data/suppliers/'.$supplier->id_supplier)
            ->assertRedirect(route('suppliers.index'));
        $this->assertSoftDeleted('suppliers', ['id_supplier' => $supplier->id_supplier]);
    }

    public function test_supplier_requires_name_and_phone(): void
    {
        $this->actingAs($this->admin)
            ->from('/master-data/suppliers/create')
            ->post('/master-data/suppliers', ['email' => 'bukan-email'])
            ->assertSessionHasErrors(['supplier_name', 'phone', 'email']);
    }

    public function test_admin_can_create_staff_with_kapster_login_account(): void
    {
        $response = $this->actingAs($this->admin)->post('/master-data/staff', [
            'staff_name' => 'Staf Baru',
            'position' => 'Kapster',
            'phone' => '0812-2222-3333',
            'address' => 'Lhokseumawe',
            'status' => 'active',
            'create_account' => 1,
            'username' => 'stafbaru',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('staff.index'));

        $staff = Staff::where('staff_name', 'Staf Baru')->firstOrFail();
        $kapsterRole = Role::where('role_name', 'kapster')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'username' => 'stafbaru',
            'id_role' => $kapsterRole->id_role,
            'id_staff' => $staff->id_staff,
            'full_name' => 'Staf Baru',
        ]);

        $user = User::where('username', 'stafbaru')->firstOrFail();
        $this->assertNotSame('rahasia123', $user->getRawOriginal('password_hash'));
        $this->assertTrue(Hash::check('rahasia123', $user->password_hash));
    }

    public function test_staff_account_requires_username_and_password(): void
    {
        $this->actingAs($this->admin)
            ->from('/master-data/staff/create')
            ->post('/master-data/staff', [
                'staff_name' => 'Staf Gagal',
                'position' => 'Kapster',
                'status' => 'active',
                'create_account' => 1,
            ])
            ->assertSessionHasErrors(['username', 'password']);

        $this->assertDatabaseMissing('staff', ['staff_name' => 'Staf Gagal']);
    }

    public function test_admin_can_update_staff_and_its_account(): void
    {
        $staff = Staff::where('staff_name', 'Fajar Nugroho')->firstOrFail();
        $account = User::where('id_staff', $staff->id_staff)->firstOrFail();

        $this->actingAs($this->admin)->put('/master-data/staff/'.$staff->id_staff, [
            'staff_name' => 'Fajar Diperbarui',
            'position' => 'Kapster Senior',
            'status' => 'active',
            'create_account' => 1,
            'username' => 'kapsterbaru',
            'password' => 'newpassword123',
        ])->assertRedirect(route('staff.index'));

        $account->refresh();
        $this->assertSame('Fajar Diperbarui', $staff->fresh()->staff_name);
        $this->assertSame('kapsterbaru', $account->username);
        $this->assertSame('Fajar Diperbarui', $account->full_name);
        $this->assertTrue(Hash::check('newpassword123', $account->password_hash));
    }

    public function test_deleting_staff_soft_deletes_and_blocks_related_account(): void
    {
        $staff = Staff::where('staff_name', 'Fajar Nugroho')->firstOrFail();

        $this->actingAs($this->admin)->delete('/master-data/staff/'.$staff->id_staff)
            ->assertRedirect(route('staff.index'));

        $this->assertSoftDeleted('staff', ['id_staff' => $staff->id_staff]);

        $this->post('/logout');
        $this->from('/login')->post('/login', [
            'username' => 'kapster',
            'password' => 'kapster123',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_master_data_hub_renders_summary(): void
    {
        $this->actingAs($this->admin)->get('/master-data')
            ->assertOk()
            ->assertSee('Barang Operasional')
            ->assertSee('Produk Grooming')
            ->assertSee('Pemasok')
            ->assertSee('Staf');
    }

    public function test_deleted_product_history_remains_in_stock_movements(): void
    {
        $product = Product::operational()->firstOrFail();
        $product->update(['current_stock' => 0]);
        StockMovement::create([
            'id_product' => $product->id_product,
            'id_user' => $this->admin->id_user,
            'movement_type' => 'masuk',
            'quantity' => 5,
            'reference_type' => 'stok_awal',
            'reference_id' => null,
            'notes' => 'riwayat',
        ]);

        $product->delete();

        $this->assertDatabaseHas('stock_movements', [
            'id_product' => $product->id_product,
            'quantity' => 5,
        ]);
        $this->actingAs($this->admin)->get('/inventory/movements')->assertOk();
    }
}
