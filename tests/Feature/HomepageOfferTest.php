<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\HomepageOffer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Tests\TestCase;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
class HomepageOfferTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'database.connections.sqlite.url' => null]);
    }

    public function test_admin_can_edit_and_hide_a_legacy_homepage_offer(): void
    {
        $category = Category::create(['name' => 'Ordinateurs', 'slug' => 'pc-portable']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Ordinateur de test',
            'description' => 'Fiche de test',
            'price' => 80,
            'old_price' => 100,
            'sku' => 'OFFRE-1',
            'quantity' => 3,
            'stock_status' => 'instock',
        ]);
        Setting::create(['subject' => HomepageOffer::SUBJECTS[1], 'content' => $product->id]);
        $this->get(route('home'))->assertOk()->assertSee('−20 %');
        $this->get(route('product', $product))->assertOk()->assertSee('"price": "80.00"', false);
        $update = route('admin.content.offer1.path-product');
        $this->actingAs(User::factory()->create())->post($update, ['product_id' => $product->id])->assertForbidden();
        $this->actingAs(User::factory()->create(['type' => 'admin']));
        $this->post($update, ['discount' => 101])->assertSessionHasErrors('discount');

        $copy = [
            'product_id' => $product->id,
            'title' => 'Informatique & création',
            'description' => 'Choisissez votre prochain ordinateur.',
            'discount' => 35,
            'button' => str_repeat('é', 45),
        ];
        $this->post($update, $copy)->assertRedirect(route('admin.content.offer1'))->assertSessionHas('success');
        $this->get(route('home'))->assertOk()->assertSee($copy['title'])->assertSee('−35 %')->assertSee($copy['button']);
        $this->assertDatabaseCount('settings', 1);
        $this->assertEquals(80, $product->fresh()->price);

        $this->post($update, array_replace($copy, ['product_id' => null]))->assertSessionHas('success');
        $this->get(route('home'))->assertDontSee('id="offres-vedettes"', false);
    }

    public function test_an_active_offer_prices_the_cart_order_and_invoice(): void
    {
        Mail::fake();
        Event::fake([\App\Events\NewOrder::class]);

        $admin = User::factory()->create(['type' => 'admin']);
        $customer = User::factory()->create();
        $category = Category::create(['name' => 'Ordinateurs', 'slug' => 'pc-portable']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Dell Latitude 5410',
            'description' => 'Fiche de test',
            'sku' => 'DELL-5410',
            'price' => 2700,
            'old_price' => 3000,
            'quantity' => 4,
            'stock_status' => 'instock',
        ]);

        $this->actingAs($customer)->postJson(route('addToCart', $product), ['quantity' => 1])->assertOk();
        $cart = Cart::where('user_id', $customer->id)->firstOrFail();
        $item = $cart->items()->firstOrFail();
        $this->assertEquals(2700, $item->price);
        $update = route('admin.content.offer1.path-product');
        $this->actingAs($admin)->post($update, ['product_id' => $product->id, 'discount' => 20])->assertSessionHas('success');
        $this->post(route('admin.content.offer2.path-product'), ['product_id' => $product->id, 'discount' => 15])->assertSessionHas('success');
        $this->get(route('admin.content.offer1'))->assertOk()->assertSee('Remise sur le prix de vente (%)')
            ->assertSee('data-price-cents="270000"', false)->assertSee('data-other-discount="15"', false);

        $this->actingAs($customer)->get(route('product', $product))
            ->assertOk()->assertSee('−20 %')->assertSee('"price": "2160.00"', false)->assertSee('2700.00 DH');
        $this->get(route('cart.index'))->assertOk()->assertSee('2160.00 DH');
        $this->postJson(route('addToCart', $product), ['quantity' => 1, 'price' => 1])
            ->assertOk()->assertJsonPath('count', 1)
            ->assertJsonPath('drawer', fn (string $drawer) => str_contains($drawer, '2 × 2160.00 DH'));
        $this->get(route('cart.addQuantity', $item))->assertRedirect();
        $this->assertEquals(6480, $cart->fresh()->total_price);
        $this->get(route('cart.decreaseQuantity', $item))->assertRedirect();
        $this->assertEquals(4320, $cart->fresh()->total_price);
        $this->get(route('checkout.page'))->assertOk()->assertSee('name="cart_subtotal" value="4320.00"', false);

        $checkout = [
            'prenom' => 'Client', 'nom' => 'Test', 'adresse' => 'Adresse de test', 'ville' => 'Témara',
            'phone' => '0600000000', 'email' => 'client@example.com', 'shipping_method' => 'gratuite',
            'payment_method' => 'cod', 'cart_subtotal' => '4320.00',
        ];

        $this->actingAs($admin)->post($update, ['product_id' => null])->assertSessionHas('success');
        $this->actingAs($customer)->from(route('checkout.page'))->post(route('order.create'), $checkout)
            ->assertRedirect(route('checkout.page'))->assertSessionHas('error', 'Les prix du panier ont changé. Vérifiez le nouveau total avant de confirmer.');
        $this->assertDatabaseCount('orders', 0);
        $this->get(route('checkout.page'))->assertOk()->assertSee('name="cart_subtotal" value="4590.00"', false);

        $this->post(route('order.create'), array_replace($checkout, ['cart_subtotal' => '4590.00']))
            ->assertRedirect(route('order.completed'));
        $order = Order::firstOrFail();
        $this->assertEquals(4590, $order->total_price);
        $this->assertEquals(2295, $order->items()->firstOrFail()->price);
        $this->assertSame('2295.00', $order->invoice_items[0]['price']);
        $this->assertDatabaseMissing('carts', ['id' => $cart->id]);

        $this->actingAs($admin)->post(route('admin.content.offer2.path-product'), ['product_id' => $product->id, 'discount' => 0])->assertSessionHas('success');
        $this->actingAs($customer)->get(route('product', $product))->assertOk()->assertSee('"price": "2700.00"', false);
        $this->get(route('orders.invoice', $order))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertSame('2295.00', $order->fresh()->invoice_items[0]['price']);
        $this->assertEquals(2700, $product->fresh()->price);
    }

    public function test_guest_cart_uses_discounted_centimes_and_recalculates_when_items_are_removed(): void
    {
        $category = Category::create(['name' => 'Accessoires', 'slug' => 'accessoires']);
        $offerProduct = Product::create([
            'category_id' => $category->id, 'name' => 'Câble', 'sku' => 'CBL-01', 'price' => 10.05,
            'description' => 'Câble de test', 'quantity' => 10, 'stock_status' => 'instock',
        ]);
        $regularProduct = Product::create([
            'category_id' => $category->id, 'name' => 'Adaptateur', 'sku' => 'ADP-01', 'price' => 12.34,
            'description' => 'Adaptateur de test', 'quantity' => 10, 'stock_status' => 'instock',
        ]);
        HomepageOffer::create(['subject' => HomepageOffer::SUBJECTS[1], 'content' => $offerProduct->id, 'optional_content_3' => ['discount' => 50]]);

        $this->postJson(route('addToCart', $offerProduct), ['quantity' => 2])->assertOk();
        $cart = Cart::firstOrFail();
        $this->withCookie(config('session.cookie'), $cart->session_id)->withCredentials();
        $this->postJson(route('addToCart', $regularProduct), ['quantity' => 1])->assertOk()->assertJsonPath('count', 2);
        $this->assertEquals(22.40, $cart->fresh()->total_price);
        $this->get(route('cart.index'))->assertOk()->assertSee('5.03 DH / unité')->assertSee('22.40 DH');

        $regularItem = $cart->items()->where('product_id', $regularProduct->id)->firstOrFail();
        $removed = $this->post(route('removeItemFromCart', $regularItem), ['_method' => 'DELETE'], ['Accept' => 'application/json']);
        $removed->assertOk()->assertJsonPath('count', 1);
        $this->assertStringContainsString('10.06 DH', $removed->json('drawer'));
        $this->assertStringNotContainsString('Adaptateur', $removed->json('drawer'));

        $this->postJson(route('addToCart', $regularProduct), ['quantity' => 1])->assertOk();
        $this->delete(route('removeItemFromCart', $cart->items()->where('product_id', $regularProduct->id)->firstOrFail()))
            ->assertRedirect()->assertSessionHas('success');
        $this->assertEquals(10.06, $cart->fresh()->total_price);
        $this->get(route('checkout.page'))->assertOk()->assertSee('name="cart_subtotal" value="10.06"', false);

        $lastItem = $cart->items()->firstOrFail();
        $this->deleteJson(route('removeItemFromCart', $lastItem))->assertOk()->assertJsonPath('count', 0)
            ->assertJsonPath('drawer', fn (string $drawer) => str_contains($drawer, 'Votre panier est vide.'));
        $this->assertDatabaseMissing('carts', ['id' => $cart->id]);

        $this->deleteJson(route('removeItemFromCart', $lastItem))->assertNotFound()->assertJsonPath('count', 0);
    }
}
