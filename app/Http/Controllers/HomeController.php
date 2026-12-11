<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\HomepageOffer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SubCategory;
use App\Support\StorefrontPricing;
use ComposerAutoloaderInit7e8c3c14ff33b199b4a0838993eb8423;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $bestCategories = Category::where('slug', 'pc-portable')
            ->orWhere('slug', 'pc-bureau')
            ->orWhere('slug', 'accessoires')
            ->get();
            
        $subcategories = SubCategory::all();
        $dayDeals = Product::where('dayDeals', true)->get();
        $dayDeals = $this->attachDolibarrImagesToProducts($dayDeals);

        $cart = $this->getUserCart();
        $selectionProducts = Product::where('selection', true)->get();
        $selectionProducts = $this->attachDolibarrImagesToProducts($selectionProducts);

        $nouveauteProducts = Product::where('nouveautes', true)->get();
        $nouveauteProducts = $this->attachDolibarrImagesToProducts($nouveauteProducts);

        $topVentesProducts = Product::where('top_ventes', true)->get();
        $topVentesProducts = $this->attachDolibarrImagesToProducts($topVentesProducts);

        $randomProducts = Product::inRandomOrder()->take(6)->get();
        $randomProducts = $this->attachDolibarrImagesToProducts($randomProducts);

        $latestProducts = Product::latest()->take(10)->get();
        $latestProducts = $this->attachDolibarrImagesToProducts($latestProducts);

        $offerSettings = StorefrontPricing::offers()->load('product.images');
        $homepageOffers = collect(HomepageOffer::SUBJECTS)->map(fn ($subject) => $offerSettings->get($subject))
            ->filter(fn ($offer) => $offer?->product);
        $slider1 = Setting::where('subject', 'content-slider-1')->first();
        $slider2 = Setting::where('subject', 'content-slider-2')->first();
        $slider3 = Setting::where('subject', 'content-slider-3')->first();


        return view('user.home', compact(
            'categories',
            'subcategories',
            'dayDeals',
            'cart',
            'randomProducts',
            'homepageOffers',
            'slider1',
            'slider2',
            'slider3',
            'selectionProducts',
            'nouveauteProducts',
            'topVentesProducts',
            'bestCategories',
            'latestProducts'
        ));
    }

    public function attachDolibarrImagesToProducts($products)
    {
        foreach ($products as $product) {
            if ($product->dolibarr_id != null) {
                $directoryPath = public_path('productsDolibarr/' . $product->dolibarr_id);

                if (File::exists($directoryPath)) {
                    $files = File::files($directoryPath);

                    $imagePaths = [];
                    foreach ($files as $file) {
                        if (in_array($file->getExtension(), ['jpg', 'jpeg', 'png', 'gif'])) {
                            if ($file->getFilename() != $product->image) {
                                $imagePaths[] = 'productsDolibarr/' . $product->dolibarr_id . '/' . $file->getFilename();
                            }
                        }
                    }

                    $product->dolibarrImages = $imagePaths;
                } else {
                    $product->dolibarrImages = [];
                }
            } else {
                $product->dolibarrImages = [];
            }
        }

        return $products;
    }

    public function products(Request $request)
    {
        $categories = Category::all();
        $subcategories = SubCategory::all();
        $randomSubCategories = SubCategory::inRandomOrder()->get();
        $products = Product::query();
        $brands = Brand::all();
        $randomProducts = Product::inRandomOrder()->take(6)->get();


        $cart = $this->getUserCart();


        if ($request->has('subcategory')) {
            $subcategoryName = urldecode($request->query('subcategory'));
            $subcategory = SubCategory::where('name', $subcategoryName)->first();
            if ($subcategory) {
                $products->where('subcategory_id', $subcategory->id);
            }
        }

        if ($request->has('min_price') && $request->has('max_price')) {
            $minPrice = $request->query('min_price');
            $maxPrice = $request->query('max_price');

            $products->whereBetween('price', [$minPrice, $maxPrice]);
        }

        if ($request->has('brand')) {
            $brand_id = urldecode($request->query('brand'));
            $brand = Brand::findOrFail($brand_id);
            if ($brand) {
                $products->where('brand_id', $brand_id);
            }
        }

        if ($request->has('category')) {
            $categoryId = urldecode($request->query('category'));
            if ($categoryId) {
                $products->where('category_id', $categoryId);
            }
        }

        if ($request->has('name')) {
            $productName = urldecode($request->query('name'));
            if ($productName) {
                $products->where('name', 'like', '%' . $productName . '%');
            }
        }

        $perPage = $request->input('per_page', 20);
        $products = $products->paginate($perPage);

        return view('user.products', compact('categories', 'products', 'subcategories', 'brands', 'cart', 'randomProducts', 'randomSubCategories'));
    }


    public function product($id)
    {
        $categories = Category::all();
        $subcategories = SubCategory::all();
        $product = Product::findOrFail($id);
        $randomProducts = Product::inRandomOrder()->take(6)->get();
        $dolibarrImages = [];

        if ($product->dolibarr_id != null) {
            $directoryPath = public_path('productsDolibarr/' . $product->dolibarr_id);
            if (File::exists($directoryPath)) {
                $files = File::files($directoryPath);
                foreach ($files as $file) {
                    // If product has no main image set, use the first file as main image
                    if (!$product->image) {
                        $product->image = $file->getFilename();
                    }
                    if ($file->getFilename() != $product->image) {
                        $dolibarrImages[] = $file->getFilename();
                    }
                }
            }
        }

        $cart = $this->getUserCart();

        return view('user.product', compact('categories', 'product', 'subcategories', 'cart', 'randomProducts', 'dolibarrImages'));
    }


    public function getUserCart()
    {
        $cart = null;
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::user()->id)->first();
        } else {
            $cart = Cart::where('session_id', session()->getId())->first();
        }
        return $cart;
    }

    public function orders()
    {
        $user_id = Auth::user()->id;
        $orders = Order::where('user_id', $user_id)->with('items.product')->latest()->get();
        $randomProducts = Product::inRandomOrder()->take(6)->get();


        $cart = $this->getUserCart();
        $categories = Category::all();

        return view('user.orders.index', compact('orders', 'cart', 'categories', 'randomProducts'));
    }
}
