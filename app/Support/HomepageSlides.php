<?php

namespace App\Support;

use App\Models\Setting;

final class HomepageSlides
{
    private const DEFAULTS = [
        1 => ['img_01.png', 'Informatique et équipements', 'PC portables, ordinateurs de bureau et accessoires. En boutique à Témara et en livraison au Maroc.'],
        2 => ['img_02.png', 'Équipez votre bureau', 'Composez un espace de travail qui vous ressemble.'],
        3 => ['img_03.png', 'Matériel et accessoires gaming', 'Retrouvez notre sélection de matériel gaming.'],
    ];

    public static function current(): array
    {
        $subjects = array_map(fn ($slot) => 'content-slider-' . $slot, array_keys(self::DEFAULTS));
        $settings = Setting::whereIn('subject', $subjects)->orderBy('id')->get()->unique('subject')->keyBy('subject');
        $slides = [];

        foreach (self::DEFAULTS as $slot => [$file, $title, $description]) {
            $setting = $settings->get('content-slider-' . $slot);
            $slides[$slot] = [
                'title' => $setting?->optional_content_1 ?? $title,
                'description' => $setting?->optional_content_2 ?? $description,
                'button' => $setting?->optional_content_3 ?? 'Explorer le catalogue',
                'image' => 'assets/user/images/slider/electronic/' . $file,
                'url' => !empty($setting?->content) ? route('product', $setting->content) : route('products'),
                'configured' => $setting !== null,
            ];
        }

        return $slides;
    }
}
