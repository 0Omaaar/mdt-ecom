<?php

namespace App\Support;

use App\Models\HomepageOffer;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

final class StorefrontPricing
{
    public static function offers(): Collection
    {
        $attributes = request()->attributes;

        if (!$attributes->has(self::class)) {
            $offers = HomepageOffer::whereIn('subject', HomepageOffer::SUBJECTS)
                ->latest('id')->get()->unique('subject')->keyBy('subject');
            $attributes->set(self::class, $offers);
        }

        return $attributes->get(self::class);
    }

    public static function discount(Product $product): int
    {
        return (int) self::offers()
            ->filter(fn (HomepageOffer $offer) => (string) $offer->content === (string) $product->getKey())
            ->max(fn (HomepageOffer $offer) => $offer->configuredDiscount() ?? 0);
    }

    public static function unitCents(Product $product): int
    {
        return intdiv(self::cents($product->price) * (100 - self::discount($product)) + 50, 100);
    }

    public static function unitPrice(Product $product): string
    {
        return self::decimal(self::unitCents($product));
    }

    public static function cents(float|int|string $price): int
    {
        return (int) round((float) $price * 100);
    }

    public static function decimal(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
