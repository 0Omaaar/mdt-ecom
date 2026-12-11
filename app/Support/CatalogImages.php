<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Facades\File;

final class CatalogImages
{
    public const PLACEHOLDER = 'assets/user/images/mdt-placeholder.png';

    public static function thumbnail(Product $product): string
    {
        return self::productFile($product, $product->image)
            ?? (self::gallery($product)[0] ?? asset(self::PLACEHOLDER));
    }

    public static function thumbnailPath(Product $product): ?string
    {
        $relative = self::findRelative(self::productDirectories($product), $product->image);

        if ($relative === null) {
            foreach (self::productFileNames($product) as $name) {
                $relative = self::findRelative(self::productDirectories($product), $name);
                if ($relative !== null) {
                    break;
                }
            }
        }

        if ($relative === null && $product->dolibarr_id) {
            $directory = 'productsDolibarr/' . $product->dolibarr_id;
            if (is_dir(public_path($directory))) {
                foreach (File::files(public_path($directory)) as $file) {
                    $relative = self::findRelative([$directory], $file->getFilename());
                    if ($relative !== null) {
                        break;
                    }
                }
            }
        }

        $relative ??= self::PLACEHOLDER;
        $fullPath = public_path($relative);

        return is_file($fullPath) ? $fullPath : null;
    }

    public static function productFile(Product $product, ?string $name): ?string
    {
        return self::find(self::productDirectories($product), $name);
    }

    public static function gallery(Product $product): array
    {
        $images = [self::productFile($product, $product->image)];

        foreach ($product->images as $image) {
            $images[] = self::productFile($product, $image->path);
        }

        if ($product->dolibarr_id) {
            $directory = 'productsDolibarr/' . $product->dolibarr_id;
            if (is_dir(public_path($directory))) {
                foreach (File::files(public_path($directory)) as $file) {
                    $images[] = self::find([$directory], $file->getFilename());
                }
            }
        }

        return array_values(array_unique(array_filter($images)));
    }

    public static function library(string $collection, ?string $name): string
    {
        return self::find(['images/' . $collection, 'images/images/' . $collection], $name)
            ?? asset(self::PLACEHOLDER);
    }

    private static function productDirectories(Product $product): array
    {
        $directories = [
            'images/products/' . $product->id,
            'images/images/products/' . $product->id,
        ];

        if ($product->dolibarr_id) {
            $directories[] = 'productsDolibarr/' . $product->dolibarr_id;
        }

        return $directories;
    }

    private static function productFileNames(Product $product): array
    {
        $names = [$product->image];

        foreach ($product->images as $image) {
            $names[] = $image->path;
        }

        return array_values(array_filter($names));
    }

    private static function find(array $directories, ?string $name): ?string
    {
        $relative = self::findRelative($directories, $name);
        if ($relative === null) {
            return null;
        }

        $directory = dirname($relative);
        $file = basename($relative);

        return asset($directory . '/' . rawurlencode($file));
    }

    private static function findRelative(array $directories, ?string $name): ?string
    {
        if (!$name || strpbrk($name, "/\\\0") !== false) {
            return null;
        }

        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'svg'], true)) {
            return null;
        }

        foreach ($directories as $directory) {
            if (is_file(public_path($directory . '/' . $name))) {
                return $directory . '/' . $name;
            }
        }

        return null;
    }
}
