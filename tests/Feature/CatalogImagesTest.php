<?php

namespace Tests\Feature;

use App\Models\Image;
use App\Models\Product;
use App\Support\CatalogImages;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Tests\TestCase;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
class CatalogImagesTest extends TestCase
{
    private string $imageRoot;

    protected function setUp(): void
    {
        parent::setUp();
        $this->imageRoot = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'mdt-catalog-' . bin2hex(random_bytes(8));
        File::makeDirectory($this->imageRoot);
        $this->app->usePublicPath($this->imageRoot);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->imageRoot);
        parent::tearDown();
    }

    public function test_nested_uploads_work_alongside_new_uploads(): void
    {
        $product = new Product(['image' => 'Main photo.png']);
        $product->id = 18;
        $product->setRelation('images', collect([new Image(['path' => 'Side photo.webp'])]));
        $this->addFile('images/images/products/18/Main photo.png');
        $this->addFile('images/images/products/18/Side photo.webp');
        $this->addFile('images/images/categories/category.jpg');

        $this->assertSame(asset('images/images/products/18/Main%20photo.png'), CatalogImages::thumbnail($product));
        $this->assertSame(asset('images/images/products/18/Side%20photo.webp'), CatalogImages::gallery($product)[1]);
        $this->assertSame(asset('images/images/categories/category.jpg'), CatalogImages::library('categories', 'category.jpg'));

        $this->addFile('images/products/18/Main photo.png');
        $this->assertSame(asset('images/products/18/Main%20photo.png'), CatalogImages::thumbnail($product));
    }

    public function test_imported_product_falls_back_to_available_photos_only(): void
    {
        $product = new Product(['image' => 'missing.jpg', 'dolibarr_id' => 42]);
        $product->id = 18;
        $product->setRelation('images', collect());
        $this->addFile('productsDolibarr/42/Readme.txt');
        $this->addFile('productsDolibarr/42/Side angle.webp');

        $this->assertSame([asset('productsDolibarr/42/Side%20angle.webp')], CatalogImages::gallery($product));
        $this->assertSame(asset('productsDolibarr/42/Side%20angle.webp'), CatalogImages::thumbnail($product));

        $product->dolibarr_id = null;
        $this->assertSame(asset(CatalogImages::PLACEHOLDER), CatalogImages::thumbnail($product));
    }

    private function addFile(string $path): void
    {
        $target = $this->imageRoot . DIRECTORY_SEPARATOR . $path;
        File::ensureDirectoryExists(dirname($target));
        File::put($target, 'image fixture');
    }
}
