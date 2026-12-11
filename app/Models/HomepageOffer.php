<?php

namespace App\Models;

use App\Support\CatalogImages;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomepageOffer extends Setting
{
    public const SUBJECTS = [1 => 'offre1-produit-id', 2 => 'offre2-produit-id'];
    public const IMAGE_DIRECTORY = 'images/homepage-offers';
    public const DEFAULT_BUTTON = 'Découvrir l’offre';

    protected $table = 'settings';

    protected function casts(): array
    {
        return ['optional_content_3' => 'array'];
    }

    protected function asJson($value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'content');
    }

    public function imageFile(): ?string
    {
        $filename = $this->optional_content_3['image'] ?? null;

        return is_string($filename) && preg_match('/\A[a-zA-Z0-9]{40}\.(?:jpg|jpeg|png|webp)\z/', $filename)
            ? $filename
            : null;
    }

    public function customImage(): ?string
    {
        $filename = $this->imageFile();
        $path = self::IMAGE_DIRECTORY . '/' . $filename;

        return $filename && is_file(public_path($path)) ? asset($path) : null;
    }

    public static function productDiscount(?Product $product): int
    {
        if (!$product || $product->old_price <= 0 || $product->price >= $product->old_price) {
            return 0;
        }

        return min(100, max(0, (int) floor(100 * ($product->old_price - $product->price) / $product->old_price)));
    }

    public function configuredDiscount(): ?int
    {
        $value = $this->optional_content_3['discount'] ?? null;

        if ($value === null) {
            return null;
        }

        return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100]]) ?: 0;
    }

    public function bannerData(?int $effectiveDiscount = null): array
    {
        $product = $this->product;
        $metadata = $this->optional_content_3 ?? [];

        return [
            'title' => $this->optional_content_1 ?? $product?->name ?? 'Choisir un produit',
            'description' => $this->optional_content_2,
            'discount' => $effectiveDiscount ?? $this->configuredDiscount() ?? self::productDiscount($product),
            'button' => $metadata['button'] ?? self::DEFAULT_BUTTON,
            'image' => $this->customImage() ?? ($product ? CatalogImages::thumbnail($product) : asset(CatalogImages::PLACEHOLDER)),
        ];
    }
}
