<?php

namespace Tests\Feature;

use App\Mail\NewsletterMail;
use App\Models\Product;
use App\Support\CatalogImages;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewsletterMailTest extends TestCase
{
    public function test_newsletter_send_mail_sends_immediately_without_queue_worker(): void
    {
        $product = Product::first();
        if (! $product) {
            $this->markTestSkipped('No product fixture available in database.');
        }

        Mail::fake();

        $response = $this->withoutMiddleware()->post(route('admin.newsletter.mail'), [
            'product_id' => $product->id,
            'emails' => 'one@example.com, two@example.com, one@example.com, ',
            'message' => 'Offre spéciale cette semaine.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', '2 e-mails envoyés avec succès.');

        Mail::assertSent(NewsletterMail::class, 2);
        Mail::assertSent(NewsletterMail::class, fn (NewsletterMail $mail) => $mail->hasTo('one@example.com')
            && $mail->productName === $product->name
            && str_ends_with($mail->productPrice, ' DH'));
        Mail::assertNotQueued(NewsletterMail::class);
    }

    public function test_newsletter_mail_embeds_local_image_and_renders_content(): void
    {
        $tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'mdt-mail-' . bin2hex(random_bytes(8));
        File::makeDirectory($tempDir);
        $imagePath = $tempDir . DIRECTORY_SEPARATOR . 'sample.png';
        // 1x1 transparent PNG
        File::put($imagePath, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='));

        try {
            config(['mail.default' => 'array']);
            $transport = Mail::mailer('array')->getSymfonyTransport();
            $transport->flush();

            Mail::to('client@example.com')->send(new NewsletterMail([
                'productName' => 'PC Portable Test',
                'productImage' => 'http://localhost/sample.png',
                'productImagePath' => $imagePath,
                'productDescription' => '<p>Description test</p>',
                'productPrice' => '2 000,00 DH',
                'messageContent' => 'Message promo',
                'productUrl' => 'http://localhost/product/1',
            ]));

            $messages = $transport->messages();
            $this->assertCount(1, $messages);
            $raw = $messages->first()->toString();
            $this->assertStringContainsString('PC Portable Test', $raw);
            $this->assertStringContainsString('2 000,00 DH', $raw);
            $this->assertStringContainsString('Message promo', $raw);
            $this->assertStringContainsString('cid:', $raw);
        } finally {
            File::deleteDirectory($tempDir);
        }
    }

    public function test_catalog_images_resolves_thumbnail_path(): void
    {
        $product = Product::first();
        if (! $product) {
            $this->markTestSkipped('No product fixture available in database.');
        }

        $path = CatalogImages::thumbnailPath($product);
        $this->assertNotNull($path);
        $this->assertFileExists($path);
    }
}
