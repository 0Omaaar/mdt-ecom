<?php

namespace Tests\Feature;

use App\Mail\NotificationMail;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\SupportMessage;
use App\Models\SupportThread;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Tests\TestCase;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
class CustomerAccountTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'database.connections.sqlite.url' => null]);
    }

    public function test_customer_can_download_a_private_invoice_with_snapshot_and_payment(): void
    {
        $customer = User::factory()->create();
        $order = Order::create([
            'user_id' => $customer->id,
            'payment_method' => 'cod',
            'total_price' => 220,
            'shipping_cost' => 50,
            'invoice_items' => [['name' => 'Écran de test', 'quantity' => 2, 'price' => '85.00']],
        ]);

        $response = $this->actingAs($customer)->get(route('orders.invoice', $order));
        $response->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertDownload('Facture-' . $order->invoiceNumber() . '.pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->actingAs(User::factory()->create())->get(route('orders.invoice', $order))->assertNotFound();
    }

    public function test_admin_delivery_transitions_reach_only_the_owning_customer(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->create(['type' => 'admin']);
        $order = Order::create(['user_id' => $customer->id, 'shipping_method' => 'transport']);
        $this->actingAs($customer)->patch(route('admin.orders.delivery', $order), ['stage' => 'prepared'])->assertForbidden();
        $this->actingAs($admin)->patch(route('admin.orders.validate', $order))->assertSessionHas('success');
        $this->patch(route('admin.orders.delivery', $order), ['stage' => 'delivered'])->assertSessionHas('error');
        foreach (['prepared', 'shipping', 'delivered'] as $stage) {
            $this->patch(route('admin.orders.delivery', $order), ['stage' => $stage])->assertSessionHas('success');
        }

        $latest = $this->actingAs($customer)->getJson(route('activity.index'))
            ->assertOk()->assertJsonPath('unread', 4)->assertJsonPath('items.0.order.stage', 'delivered')->json('items.0.id');
        $this->patchJson(route('activity.read'), ['through' => $latest])->assertNoContent();
        $this->getJson(route('activity.index'))->assertJsonPath('unread', 0);
        $this->actingAs(User::factory()->create())->getJson(route('activity.index'))->assertJsonCount(0, 'items');
    }

    public function test_support_file_typing_read_status_and_resolution_are_private(): void
    {
        Storage::fake('local');
        $customer = User::factory()->create();
        $admin = User::factory()->create(['type' => 'admin']);
        $other = User::factory()->create();

        $this->actingAs($customer)->post(route('support.store'), [
            'subject' => 'Suivi d’une commande',
            'image' => UploadedFile::fake()->image('preuve.png'),
        ])->assertRedirect();
        $thread = SupportThread::firstOrFail();
        $image = SupportMessage::firstOrFail();
        Storage::disk('local')->assertExists($image->image_path);

        $this->actingAs($other)->getJson(route('support.updates', $thread))->assertNotFound();
        $this->get(route('support.attachment', $image))->assertNotFound();
        $this->getJson(route('admin.support.updates', $thread))->assertForbidden();

        $this->actingAs($admin)->postJson(route('admin.support.typing', $thread))->assertNoContent();
        $this->patchJson(route('admin.support.read', $thread), ['through' => $image->id])->assertNoContent();
        $this->get(route('support.attachment', $image))->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->actingAs($customer)->getJson(route('support.updates', $thread))
            ->assertJsonPath('typing', true)->assertJsonPath('otherReadId', $image->id);
        $this->post(route('support.send', $thread), ['image' => UploadedFile::fake()->create('note.txt', 1, 'text/plain')])->assertSessionHasErrors('image');
        $this->actingAs($admin)->postJson(route('admin.support.send', $thread), ['body' => 'Votre demande est traitée.'])->assertCreated();
        $this->patch(route('admin.support.resolve', $thread))->assertSessionHas('success');
        $this->actingAs($customer)->getJson(route('support.updates', $thread))
            ->assertJsonPath('resolved', true)->assertJsonPath('messages.1.body', 'Votre demande est traitée.');
        $this->postJson(route('support.send', $thread), ['body' => 'Merci'])->assertConflict();
        $this->getJson(route('activity.index'))->assertJsonPath('unread', 2);
    }

    public function test_quick_add_returns_drawer_and_respects_total_stock(): void
    {
        $category = Category::create(['name' => 'Ordinateurs', 'slug' => 'ordinateurs']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Ordinateur',
            'description' => 'Fiche de test',
            'price' => 100,
            'sku' => 'TEST-1',
            'quantity' => 1,
            'stock_status' => 'instock',
        ]);
        $this->actingAs(User::factory()->create())->postJson(route('addToCart', $product), ['quantity' => 1])
            ->assertOk()->assertJsonPath('count', 1)->assertJsonStructure(['drawer']);
        $this->postJson(route('addToCart', $product), ['quantity' => 1])->assertUnprocessable();
        $this->assertDatabaseHas('cart_items', ['product_id' => $product->id, 'quantity' => 1]);
    }

    public function test_contact_validates_fields_and_refuses_unverified_submissions(): void
    {
        config([
            'services.recaptcha.key' => 'test-site-key',
            'services.recaptcha.secret' => 'test-secret-key',
        ]);
        Mail::fake();
        Event::fake();
        Http::fake(['www.google.com/*' => Http::sequence()->push(['success' => false])->push(['success' => true])]);
        $payload = ['name' => 'Client de test', 'email' => 'client@example.test', 'subject' => 'Livraison', 'message' => 'Bonjour'];
        $this->postJson(route('contact.store'), $payload)->assertUnprocessable()->assertJsonValidationErrors('g-recaptcha-response');
        $this->postJson(route('contact.store'), array_replace($payload, ['email' => 'adresse invalide', 'g-recaptcha-response' => 'test']))->assertUnprocessable()->assertJsonValidationErrors('email');
        Http::assertNothingSent();

        $this->post(route('contact.store'), $payload + ['g-recaptcha-response' => 'test'])->assertSessionHasErrors('g-recaptcha-response');
        $this->assertDatabaseCount('contact_submissions', 0);
        Mail::assertNothingSent();
        $this->post(route('contact.store'), $payload + ['g-recaptcha-response' => 'test'])->assertSessionHas('success');
        $this->assertDatabaseCount('contact_submissions', 1);
    }

    public function test_contact_submits_without_recaptcha_and_notifies_admin_when_keys_missing(): void
    {
        config([
            'services.recaptcha.key' => null,
            'services.recaptcha.secret' => null,
            'mail.from.address' => 'admin@example.test',
        ]);
        Mail::fake();
        Event::fake();
        Http::fake();
        $payload = ['name' => 'Salma Test', 'email' => 'salma@example.test', 'subject' => 'Conseil produit', 'message' => 'Bonjour, ce PC est-il disponible ?'];

        $this->post(route('contact.store'), $payload)->assertSessionHas('success');
        $this->assertDatabaseHas('contact_submissions', ['email' => 'salma@example.test', 'status' => 'Nouveau']);
        $this->assertDatabaseHas('notifications', ['subject' => 'new-contact']);
        Http::assertNothingSent();
        Mail::assertSent(NotificationMail::class, fn (NotificationMail $mail) => $mail->hasTo('admin@example.test')
            && $mail->envelope()->replyTo[0]->address === $payload['email']
            && str_contains($mail->render(), $payload['message']));

        $this->post(route('contact.store'), $payload + ['hp_field' => 'automated'])->assertSessionHas('success');
        $this->assertDatabaseCount('contact_submissions', 1);
        Mail::assertSentCount(1);
    }
}
