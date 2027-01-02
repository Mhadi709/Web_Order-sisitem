<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleUser;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_shows_active_products(): void
    {
        Product::create([
            'name' => 'Produk tersedia',
            'price' => '10000.00',
            'stock' => 3,
            'is_active' => true,
        ]);
        Product::create([
            'name' => 'Produk nonaktif',
            'price' => '20000.00',
            'stock' => 3,
            'is_active' => false,
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Produk tersedia')
            ->assertDontSee('Produk nonaktif');
    }

    public function test_homepage_and_menu_show_the_cafe_catalog(): void
    {
        Product::create([
            'name' => 'Iced Uji Matcha Latte',
            'category' => 'minuman',
            'description' => 'Matcha Kyoto dan susu oat dingin.',
            'image_url' => 'https://example.com/matcha.jpg',
            'price' => '42000.00',
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Lapis')
            ->assertSee('Seduh')
            ->assertSee('Iced Uji Matcha Latte')
            ->assertSee('data-outlet-open', false)
            ->assertSee('data-outlet-modal', false)
            ->assertSee('data-fallback-placeholder', false);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Menu Minuman')
            ->assertSee('Iced Uji Matcha Latte');
    }

    public function test_authentication_and_product_detail_pages_render(): void
    {
        $product = Product::create([
            'name' => 'Iced Uji Matcha Latte',
            'category' => 'minuman',
            'description' => 'Matcha Kyoto dan susu oat dingin.',
            'image_url' => '/images/design/iced-uji-matcha-latte.jpg',
            'price' => '42000.00',
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke Akun')
            ->assertSee('Masuk dengan Google')
            ->assertDontSee('class="auth-label"', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Buat akun pelanggan baru')
            ->assertSee('Lanjutkan dengan Google');

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Iced Uji Matcha Latte')
            ->assertSee('Minuman')
            ->assertSee('Masuk untuk Memesan');
    }

    public function test_language_choice_persists_and_translates_shared_pages(): void
    {
        $this->from(route('login'))
            ->post(route('locale.update', 'en'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('locale', 'en');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Welcome back')
            ->assertSee('Explore');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Senopati Outlet');

        $customer = User::factory()->create();
        $order = Order::create([
            'user_id' => $customer->id,
            'total_amount' => '0.00',
            'status' => 'pending_payment',
            'payment_status' => 'pending',
            'pickup_location' => 'Outlet Senopati, Jakarta Selatan',
            'phone' => '081234567890',
        ]);

        $this->actingAs($customer)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Personal Details & Preferences');

        $this->get(route('orders.index'))
            ->assertOk()
            ->assertSee('Track Order Status');

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Order Details');
    }

    public function test_unsupported_language_choice_is_rejected(): void
    {
        $this->post(route('locale.update', 'fr'))
            ->assertNotFound();
    }

    public function test_product_variant_and_order_options_are_saved_and_checked_out(): void
    {
        $customer = User::factory()->create();
        $product = Product::create([
            'name' => 'Matcha Mille Crepe',
            'category' => 'dessert',
            'price' => '58000.00',
            'stock' => 4,
            'is_active' => true,
        ]);
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'name' => 'Whole Cake (6 inch)',
            'price' => '390000.00',
            'stock' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($customer)
            ->from(route('products.show', $product))
            ->post(route('cart.add', $product), [
                'quantity' => 1,
                'variant_id' => $variant->id,
                'sugar_level' => 'less',
                'order_note' => 'Add one small candle',
            ])
            ->assertRedirect(route('cart.show'));

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Whole Cake (6 inch)')
            ->assertSee('data-gallery-next', false)
            ->assertSee('data-review-open', false)
            ->assertSee('id="product-reviews"', false);

        $this->get(route('cart.show'))
            ->assertOk()
            ->assertSee('Whole Cake (6 inch)')
            ->assertSee('Add one small candle');

        $this->post(route('checkout.store'), ['phone' => '081234567890'])
            ->assertRedirect(route('orders.show', 1));

        $order = Order::query()->with('items')->findOrFail(1);
        $this->assertSame('390000.00', $order->total_amount);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertSame(1, $variant->fresh()->stock);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'variant_name' => 'Whole Cake (6 inch)',
            'sugar_level' => 'less',
            'order_note' => 'Add one small candle',
            'unit_price' => '390000.00',
            'line_total' => '390000.00',
        ]);
    }

    public function test_product_cannot_be_added_with_another_products_variant(): void
    {
        $product = Product::create([
            'name' => 'Crepe A',
            'price' => '58000.00',
            'stock' => 2,
            'is_active' => true,
        ]);
        $otherProduct = Product::create([
            'name' => 'Crepe B',
            'price' => '58000.00',
            'stock' => 2,
            'is_active' => true,
        ]);
        $variant = ProductVariant::create([
            'product_id' => $otherProduct->id,
            'name' => 'Whole Cake',
            'price' => '390000.00',
            'stock' => 2,
            'is_active' => true,
        ]);

        $this->post(route('cart.add', $product), [
            'quantity' => 1,
            'variant_id' => $variant->id,
        ])
            ->assertSessionHasErrors('variant_id')
            ->assertSessionMissing('cart');

    }

    public function test_google_login_redirects_to_login_when_oauth_is_not_configured(): void
    {
        $this->get(route('login.google'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');
    }

    public function test_google_login_redirects_to_the_google_provider_when_configured(): void
    {
        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);
        Socialite::fake('google');

        $this->get(route('login.google'))
            ->assertRedirect('https://socialite.fake/google/authorize');
    }

    public function test_google_callback_creates_a_verified_customer_for_a_verified_email(): void
    {
        Socialite::fake('google', GoogleUser::fake([
            'name' => 'Nadia Google',
            'email' => 'nadia@example.com',
            'email_verified' => true,
        ]));

        $this->get(route('login.google.callback', ['code' => 'google-code']))
            ->assertRedirect(route('products.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Nadia Google',
            'email' => 'nadia@example.com',
            'role' => 'customer',
        ]);
        $this->assertNotNull(User::query()->where('email', 'nadia@example.com')->value('email_verified_at'));
    }

    public function test_google_callback_does_not_create_an_account_for_an_unverified_email(): void
    {
        Socialite::fake('google', GoogleUser::fake([
            'email' => 'unverified@example.com',
            'email_verified' => false,
        ]));

        $this->get(route('login.google.callback', ['code' => 'google-code']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'unverified@example.com']);
    }

    public function test_google_callback_preserves_existing_account_role(): void
    {
        $admin = User::factory()->create([
            'email' => 'Admin@example.com',
            'role' => 'admin',
            'email_verified_at' => null,
        ]);
        Socialite::fake('google', GoogleUser::fake([
            'email' => 'admin@example.com',
            'email_verified' => true,
        ]));

        $this->get(route('login.google.callback', ['code' => 'google-code']))
            ->assertRedirect(route('products.index'));

        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
        ]);
        $this->assertNotNull($admin->fresh()->email_verified_at);
    }

    public function test_google_callback_returns_a_login_error_when_the_oauth_state_is_invalid(): void
    {
        Socialite::fake('google', fn () => throw new InvalidStateException);

        $this->get(route('login.google.callback', ['code' => 'google-code']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
    }

    public function test_seeder_backfills_missing_catalog_images_without_overwriting_existing_data(): void
    {
        Product::create([
            'name' => 'Iced Uji Matcha Latte',
            'category' => 'minuman',
            'description' => 'Data katalog lama.',
            'price' => '30000.00',
            'stock' => 7,
            'is_active' => true,
        ]);
        Product::create([
            'name' => 'Belgian Dark Choco Iced',
            'category' => 'minuman',
            'description' => 'Foto khusus outlet.',
            'image_url' => 'https://example.com/custom.jpg',
            'price' => '35000.00',
            'stock' => 5,
            'is_active' => true,
        ]);
        Product::create([
            'name' => 'Basque Burnt Cheesecake',
            'category' => 'dessert',
            'description' => 'URL desain lama sudah tidak aktif.',
            'image_url' => 'https://lh3.googleusercontent.com/aida/expired',
            'price' => '40000.00',
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->seed();

        $this->assertNotEmpty(Product::query()->where('name', 'Iced Uji Matcha Latte')->value('image_url'));
        $this->assertDatabaseHas('products', [
            'name' => 'Iced Uji Matcha Latte',
            'price' => '30000.00',
            'stock' => 7,
        ]);
        $this->assertDatabaseHas('products', [
            'name' => 'Belgian Dark Choco Iced',
            'image_url' => 'https://example.com/custom.jpg',
            'price' => '35000.00',
            'stock' => 5,
        ]);
        $this->assertSame(
            '/images/design/basque-burnt-cheesecake.jpg',
            Product::query()->where('name', 'Basque Burnt Cheesecake')->value('image_url'),
        );
    }

    public function test_legacy_catalog_image_urls_resolve_to_design_assets(): void
    {
        $product = Product::create([
            'name' => 'Basque Burnt Cheesecake',
            'image_url' => 'https://images.pexels.com/photos/1126359/pexels-photo-1126359.jpeg',
            'price' => '52000.00',
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->assertSame(
            asset('images/design/basque-burnt-cheesecake.jpg'),
            $product->imageSource(),
        );
    }

    public function test_registered_customer_can_place_and_pay_for_an_order(): void
    {
        $product = Product::create([
            'name' => 'Kopi',
            'price' => '12500.00',
            'stock' => 4,
            'is_active' => true,
        ]);

        $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'customer@example.com',
            'phone' => '081234567890',
            'password' => 'password-aman',
            'password_confirmation' => 'password-aman',
        ])->assertRedirect(route('products.index'));

        $this->assertAuthenticated();
        $this->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), [
                'phone' => '081234567890',
            ])
            ->assertRedirect(route('orders.show', 1));

        $order = Order::query()->with('items')->findOrFail(1);
        $this->assertSame('25000.00', $order->total_amount);
        $this->assertSame('pending_payment', $order->status);
        $this->assertSame('LS-000001', $order->pickup_code);
        $this->assertSame(2, $product->fresh()->stock);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_name' => 'Kopi',
            'quantity' => 2,
            'line_total' => '25000.00',
        ]);

        $this->post(route('orders.pay', $order))
            ->assertRedirect(route('orders.show', $order));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);
    }

    public function test_checkout_rolls_back_if_inventory_is_insufficient(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Produk terbatas',
            'price' => '5000.00',
            'stock' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), [
                'phone' => '081234567890',
            ])
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_customer_cannot_open_admin_pages(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.products.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_product_with_local_design_image_path(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Matcha Baru',
                'category' => 'minuman',
                'description' => 'Matcha Uji dan susu oat.',
                'image_url' => '/images/design/iced-uji-matcha-latte.jpg',
                'price' => '42000',
                'stock' => 4,
                'is_active' => true,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Matcha Baru',
            'image_url' => '/images/design/iced-uji-matcha-latte.jpg',
        ]);
    }

    public function test_admin_can_cancel_unpaid_order_and_restore_inventory(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create();
        $product = Product::create([
            'name' => 'Produk dipesan',
            'price' => '7000.00',
            'stock' => 2,
            'is_active' => true,
        ]);
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'name' => 'Besar',
            'price' => '9000.00',
            'stock' => 1,
            'is_active' => true,
        ]);
        $order = Order::create([
            'user_id' => $customer->id,
            'total_amount' => '9000.00',
            'status' => 'pending_payment',
            'payment_status' => 'pending',
            'pickup_location' => 'Outlet Senopati, Jakarta Selatan',
            'phone' => '081200000000',
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name' => $product->name,
            'variant_name' => $variant->name,
            'quantity' => 1,
            'unit_price' => '9000.00',
            'line_total' => '9000.00',
        ]);
        $product->decrement('stock');
        $variant->decrement('stock');

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), ['status' => 'cancelled'])
            ->assertRedirect(route('admin.orders.index'));

        $this->assertSame(2, $product->fresh()->stock);
        $this->assertSame(1, $variant->fresh()->stock);
        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_admin_can_mark_a_paid_order_ready_for_pickup(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create();
        $order = Order::create([
            'user_id' => $customer->id,
            'total_amount' => '7000.00',
            'status' => 'processing',
            'payment_status' => 'paid',
            'pickup_location' => 'Outlet Senopati, Jakarta Selatan',
            'pickup_code' => 'LS-000123',
            'phone' => '081200000000',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), ['status' => 'ready'])
            ->assertRedirect(route('admin.orders.index'));

        $this->actingAs($customer)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('LS-000123')
            ->assertSee('Kode Pengambilan');
    }

    public function test_customer_can_update_profile_preferences(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Nadia Putri',
                'phone' => '081234567890',
                'sugar_preference' => 'less',
            ])
            ->assertRedirect(route('profile.show'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nadia Putri',
            'phone' => '081234567890',
            'sugar_preference' => 'less',
        ]);
    }
}
