<?php

namespace Tests\Feature;

use App\Models\BillingCounter;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('orders.create'))->assertRedirect(route('login'));
        $this->get(route('sales.index'))->assertRedirect(route('login'));
        $this->get(route('users.index'))->assertRedirect(route('login'));
    }

    public function test_login_and_logout_flow_redirects_by_role(): void
    {
        $biller = User::factory()->create([
            'email' => 'biller@test.com',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_BILLER,
            'is_active' => true,
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'biller@test.com',
            'password' => 'secret123',
        ])->assertRedirect(route('orders.create'));

        $this->assertAuthenticatedAs($biller);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_deactivated_user_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'disabled@test.com',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_BILLER,
            'is_active' => false,
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'disabled@test.com',
            'password' => 'secret123',
        ])->assertSessionHasErrors(['email']);

        $this->assertGuest();
    }

    public function test_biller_permissions_and_order_scoping(): void
    {
        Queue::fake();

        $biller1 = User::factory()->create(['name' => 'Biller One', 'role' => User::ROLE_BILLER, 'is_active' => true]);
        $biller2 = User::factory()->create(['name' => 'Biller Two', 'role' => User::ROLE_BILLER, 'is_active' => true]);
        $product = Product::factory()->create(['stock_quantity' => 20]);
        $customer = Customer::factory()->create();
        $counter = BillingCounter::factory()->create();

        // Biller 2 creates an order
        $this->actingAs($biller2)->post(route('orders.store'), [
            'customer' => ['name' => $customer->name, 'email' => $customer->email],
            'billing_counter_id' => $counter->id,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertRedirect();
        $biller2Order = Order::firstOrFail();

        // Biller 1 checks permissions
        $this->actingAs($biller1);
        $this->get(route('orders.create'))->assertOk();
        $this->get(route('products.index'))->assertOk();
        $this->get(route('customers.index'))->assertOk();

        // Forbidden routes for biller
        $this->get(route('products.create'))->assertForbidden();
        $this->get(route('products.edit', $product))->assertForbidden();
        $this->delete(route('products.destroy', $product))->assertForbidden();
        $this->delete(route('customers.destroy', $customer))->assertForbidden();
        $this->get(route('inventory.index'))->assertForbidden();
        $this->get(route('sales.index'))->assertForbidden();
        $this->get(route('users.index'))->assertForbidden();

        // Cannot view another biller's order or invoice
        $this->get(route('orders.show', $biller2Order))->assertForbidden();
        $this->get(route('orders.invoice', $biller2Order))->assertForbidden();
    }

    public function test_manager_can_access_sales_overview_and_inventory_but_not_users(): void
    {
        $manager = User::factory()->create(['role' => User::ROLE_MANAGER, 'is_active' => true]);

        $this->actingAs($manager);
        $this->get(route('dashboard'))->assertOk();
        $this->get(route('sales.index'))->assertOk();
        $this->get(route('inventory.index'))->assertOk();
        $this->get(route('products.create'))->assertOk();
        $this->get(route('users.index'))->assertForbidden();
    }

    public function test_superadmin_can_create_product_with_image_and_delete_unused_product(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_SUPERADMIN, 'is_active' => true]);
        $this->actingAs($admin);

        $file = UploadedFile::fake()->image('coffee.jpg', 300, 300);

        $this->post(route('products.store'), [
            'name' => 'Filter Coffee',
            'code' => 'COF-900',
            'price' => '180.00',
            'tax_percentage' => '5.00',
            'stock_quantity' => 15,
            'image' => $file,
        ])->assertRedirect();

        $product = Product::where('code', 'COF-900')->firstOrFail();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);

        // Delete unused product cleanly
        $this->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_sales_overview_displays_biller_and_order_details(): void
    {
        Queue::fake();

        $admin = User::factory()->create(['role' => User::ROLE_SUPERADMIN, 'is_active' => true]);
        $biller = User::factory()->create(['name' => 'Ravi Biller', 'role' => User::ROLE_BILLER, 'is_active' => true]);
        $product = Product::factory()->create(['price' => '100.00', 'tax_percentage' => '5.00', 'stock_quantity' => 10]);
        $counter = BillingCounter::factory()->create();

        $this->actingAs($biller)->post(route('orders.store'), [
            'customer' => ['name' => 'Sales Buyer', 'email' => 'buyer@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
        ])->assertRedirect();

        $order = Order::firstOrFail();

        $this->actingAs($admin)
            ->get(route('sales.index', ['biller_id' => $biller->id]))
            ->assertOk()
            ->assertSee('Ravi Biller')
            ->assertSee($order->order_number)
            ->assertSee('Sales Buyer')
            ->assertSee('210.00');
    }
}
