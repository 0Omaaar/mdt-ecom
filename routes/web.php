<?php
include_once 'auth.php';

// SEO Routes - Sitemap & Robots
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', function () {
    $robots  = "User-agent: *\n";
    $robots .= "Allow: /\n";
    $robots .= "Disallow: /admin/\n";
    $robots .= "Disallow: /cart\n";
    $robots .= "Disallow: /checkout\n";
    $robots .= "Disallow: /my-orders\n";
    $robots .= "Disallow: /login\n";
    $robots .= "Disallow: /registration\n";
    $robots .= "\n";
    $robots .= "Sitemap: " . route('sitemap') . "\n";
    return response($robots, 200)->header('Content-Type', 'text/plain');
})->name('robots');

use App\Events\NewOrder;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ClearTmpController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UploadTemporaryImageController;
use App\Http\Controllers\DeleteTemporaryImageController;
use App\Http\Controllers\DolibarrController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KartiController;
use App\Http\Controllers\ManageContentController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SettingsContoller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\SupportThread;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\brand;

//USER ROOTES
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [HomeController::class, 'products'])->name('products');
Route::get('/product/{id}', [HomeController::class, 'product'])->name('product');
Route::post('/send/review/{id}', [ReviewController::class, 'store'])->name('review.store');
Route::get('/contact',[ContactController::class, 'index'])->name('contact');
Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');
Route::post('/newsletter/store', [NewsletterController::class, 'store'])->name('newsletter.store');


//KARTI API
Route::prefix('giftcards')->group(function () {
    Route::get('/brands', [KartiController::class, 'getBrands'])->name('giftcards.brands');
    Route::get('/denoms/{brandId}', [KartiController::class, 'getDenoms'])->name('giftcards.denoms');
    Route::post('/reserve', [KartiController::class, 'reserveCard'])->name('giftcards.reserve');
    Route::get('/details/{reserveId}', [KartiController::class, 'getCardDetails'])->name('giftcards.details');
});


// ADMIN ROUTE
Route::get('/admin/index', function (Request $request) {
    $totalProducts = Product::count();
    $totalProductsInStock = Product::where('stock_status', 'instock')->count();
    $totalProductsOutStock = Product::where('stock_status', 'outstock')->count();
    $totalProductsLowStock = Product::where('quantity', '<', '10')->count();

    $totalOrders = Order::count();
    $totalOrdersEnAttente = Order::where('status', 'en attente')->count();
    $totalOrdersValidee = Order::where('status', 'validée')->count();
    $totalOrdersAnnulee = Order::where('status', 'annulée')->count();
    $dashboardDate = now('Africa/Casablanca')->startOfDay();
    $storageTimezone = config('app.timezone');
    $ordersToday = Order::where('created_at', '>=', $dashboardDate->copy()->setTimezone($storageTimezone))
        ->where('created_at', '<', $dashboardDate->copy()->addDay()->setTimezone($storageTimezone))->count();
    $unreadContactNotifications = Notification::where('subject', 'new-contact')
        ->where('id', '>', (int) $request->user()->admin_notifications_read_id)->count();
    $openSupportRequests = SupportThread::whereNull('resolved_at')->count();

    $orders = Order::latest()->take(5)->get();

    $mostOrderedProducts = DB::table('order_items')
        ->select('order_items.product_id',
                DB::raw('count(order_items.id) as order_count'),
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                'products.name',
                'products.price',
                'products.id')
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->groupBy('order_items.product_id', 'products.name', 'products.price', 'products.id')
        ->orderBy('order_count', 'desc')
        ->get();

    $monthlySales = [];
    for ($month = 1; $month <= 12; $month++) {
        $monthlySales[] = [
            'month' => Carbon::create()->month($month)->format('M'),
            'sales' => Order::where('status', 'validée')
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', $dashboardDate->year)
                ->count(),
        ];
    }

    $totalSalesCount = DB::table('order_items')->sum('quantity') ?? 0;
    $totalInventoryCost = Product::sum(DB::raw('price * quantity')) ?? 0;
    $totalRevenue = Order::where('status', '!=', 'annulée')->sum('total_price') ?? 0;

    return view('admin.index', compact(
        'totalProducts',
        'totalProductsInStock',
        'totalProductsOutStock',
        'totalProductsLowStock',
        'orders',
        'monthlySales',
        'mostOrderedProducts',
        'totalOrders',
        'totalOrdersEnAttente',
        'totalOrdersValidee',
        'totalOrdersAnnulee',
        'dashboardDate',
        'ordersToday',
        'unreadContactNotifications',
        'openSupportRequests',
        'totalSalesCount',
        'totalInventoryCost',
        'totalRevenue'
    ));
})->middleware('isAdmin')->name('admin.index');


//categories
Route::get('/admin/categories/index', [CategoryController::class, 'index'])->middleware('auth', 'isAdmin')->name('admin.categories.index');
Route::post('/admin/categories/store', [CategoryController::class, 'store'])->middleware('auth', 'isAdmin')->name('admin.categories.store');
Route::put('/admin/categories/update/{id}', [CategoryController::class, 'update'])->middleware('auth', 'isAdmin')->name('admin.categories.update');
Route::delete('/admin/categories/delete/{id}', [CategoryController::class, 'destroy'])->middleware('auth', 'isAdmin')->name('admin.categories.destroy');
Route::post('/admin/categories/bulk-delete', [CategoryController::class, 'bulkDestroy'])->middleware('auth', 'isAdmin')->name('admin.categories.bulk_destroy');

//sub categories
Route::get('/admin/subCategories/index', [SubCategoryController::class, 'index'])->middleware('auth', 'isAdmin')->name('admin.subCategories.index');
Route::post('/admin/subCategories/store', [SubCategoryController::class, 'store'])->middleware('auth', 'isAdmin')->name('admin.subCategories.store');
Route::put('/admin/subCategories/update/{id}', [SubCategoryController::class, 'update'])->middleware('auth', 'isAdmin')->name('admin.subCategories.update');
Route::delete('/admin/subCategories/delete/{id}', [SubCategoryController::class, 'destroy'])->middleware('auth', 'isAdmin')->name('admin.subCategories.destroy');
Route::post('/admin/subCategories/bulk-delete', [SubCategoryController::class, 'bulkDestroy'])->middleware('auth', 'isAdmin')->name('admin.subCategories.bulk_destroy');

//admin orders
Route::get('/admin/orders/index', [OrderController::class, 'getOrders'])->middleware('auth', 'isAdmin')->name('admin.orders.index');
Route::get('/admin/order/show/{id}', [OrderController::class, 'showOrder'])->middleware('auth', 'isAdmin')->name('admin.orders.show');
Route::patch('/admin/order/validate/{id}', [OrderController::class, 'validate'])->middleware('auth', 'isAdmin')->name('admin.orders.validate');
Route::patch('/admin/order/cancel/{id}', [OrderController::class, 'cancel'])->middleware('auth', 'isAdmin')->name('admin.orders.cancel');
Route::patch('/admin/order/{order}/delivery', [OrderController::class, 'updateDelivery'])->middleware('auth', 'isAdmin')->name('admin.orders.delivery');
Route::delete('/admin/order/delete/{id}', [OrderController::class, 'delete'])->middleware('auth', 'isAdmin')->name('admin.orders.delete');
Route::patch('/admin/order/payments/cancel/{id}', [OrderController::class, 'cancelPayment'])->middleware('auth', 'isAdmin')->name('admin.payments.cancel');
Route::patch('/admin/order/payments/validate/{id}', [OrderController::class, 'validatePayment'])->middleware('auth', 'isAdmin')->name('admin.payments.validate');
Route::patch('/admin/order/payments/rembourser/{id}', [OrderController::class, 'rembourser'])->middleware('auth', 'isAdmin')->name('admin.payments.rembourser');


//files upload
Route::post('/upload', [UploadTemporaryImageController::class, 'upload'])->name('upload');
Route::delete('/delete', [DeleteTemporaryImageController::class, 'delete'])->name('delete');

Route::post('/clear-temp', [ClearTmpController::class, 'clearTempFolder'])->name('clear.temp');


//products
Route::get('/admin/products/index', [ProductController::class, 'index'])->middleware('auth', 'isAdmin')->name('admin.products.index');
Route::get('/admin/product/{id}', [ProductController::class, 'show'])->middleware('auth', 'isAdmin')->name('admin.products.show');
Route::get('/admin/products/create', [ProductController::class, 'create'])->middleware('auth', 'isAdmin')->name('admin.products.create');
Route::get('/admin/products/edit/{id}', [ProductController::class, 'edit'])->middleware('auth', 'isAdmin')->name('admin.products.edit');
Route::post('/admin/products/store', [ProductController::class, 'store'])->middleware('auth', 'isAdmin')->name('admin.products.store');
Route::put('/admin/products/update/{id}', [ProductController::class, 'update'])->middleware('auth', 'isAdmin')->name('admin.products.update');
Route::delete('/admin/products/delete/{id}', [ProductController::class, 'destroy'])->middleware('auth', 'isAdmin')->name('admin.products.destroy');
Route::delete('/admin/products/{productId}/image/{imageId}', [ProductController::class, 'destroyImage'])->middleware('auth', 'isAdmin')->name('admin.products.image.destroy');
Route::post('/admin/products/bulk-delete', [ProductController::class, 'bulkDestroy'])->middleware('auth', 'isAdmin')->name('admin.products.bulk_destroy');


//reviews
Route::get('/admin/reviews/index', [ReviewController::class, 'index'])->middleware('auth', 'isAdmin')->name('admin.reviews.index');
Route::delete('/admin/reviews/delete/{id}', [ReviewController::class, 'destroy'])->middleware('auth', 'isAdmin')->name('admin.reviews.destroy');
Route::post('/admin/review/answer/mail/{id}', [ReviewController::class, 'answerReviewWithMail'])->middleware('auth', 'isAdmin')->name('admin.reviews.answer');

//contacts
Route::get('/admin/contact/index', [ContactController::class, 'admin_index'])->middleware('auth', 'isAdmin')->name('admin.contact.index');
Route::delete('/admin/contact/delete/{id}', [ContactController::class, 'destroy'])->middleware('auth', 'isAdmin')->name('admin.contact.destroy');
Route::post('/admin/contact/answer/mail/{id}', [ContactController::class, 'answerContactWithMail'])->middleware('auth', 'isAdmin')->name('admin.contact.answer');

//brands
Route::get('/admin/brands/index', [BrandController::class, 'index'])->middleware('auth', 'isAdmin')->name('admin.brands.index');
Route::post('/admin/brands/store', [BrandController::class, 'store'])->middleware('auth', 'isAdmin')->name('admin.brands.store');
Route::put('/admin/brands/update/{id}', [BrandController::class, 'update'])->middleware('auth', 'isAdmin')->name('admin.brands.update');
Route::delete('/admin/brands/delete/{id}', [BrandController::class, 'destroy'])->middleware('auth', 'isAdmin')->name('admin.brands.destroy');


//cart
Route::post('/addToCart/{id}', [CartController::class, 'addToCart'])->name('addToCart');
Route::delete('/removeItemFromCart/{id}', [CartController::class, 'removeItemFromCart'])->name('removeItemFromCart');

//cart page
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/addQuantity/{id}', [CartController::class, 'addQuantity'])->name('cart.addQuantity');
Route::get('/decreaseQuantity/{id}', [CartController::class, 'decreaseQuantity'])->name('cart.decreaseQuantity');

//checkout page
Route::get('/checkout', [CheckoutController::class, 'checkoutPage'])->name('checkout.page');
Route::get('/order-completed', [CheckoutController::class, 'orderCompleted'])->name('order.completed');

//get user orders page
Route::get('/my-orders', [HomeController::class, 'orders'])->middleware('auth')->name('my-orders');
Route::get('/orders/{id}/invoice', [\App\Http\Controllers\InvoiceController::class, 'show'])->whereNumber('id')->name('orders.invoice');

Route::middleware('auth')->group(function () {
    Route::get('/account/activity', [\App\Http\Controllers\ActivityController::class, 'index'])->name('activity.index');
    Route::patch('/account/activity/read', [\App\Http\Controllers\ActivityController::class, 'read'])->name('activity.read');
    Route::get('/assistance/fichier/{message}', [\App\Http\Controllers\SupportController::class, 'attachment'])->name('support.attachment');
    Route::post('/assistance', [\App\Http\Controllers\SupportController::class, 'store'])->name('support.store');
});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/activity', [\App\Http\Controllers\ActivityController::class, 'index'])->name('admin.activity.index');
    Route::patch('/admin/activity/read', [\App\Http\Controllers\ActivityController::class, 'read'])->name('admin.activity.read');
    Route::patch('/admin/assistance/{thread}/resolve', [\App\Http\Controllers\SupportController::class, 'resolve'])->name('admin.support.resolve');
});

foreach (['support' => ['assistance', ['auth']], 'admin.support' => ['admin/assistance', ['auth', 'isAdmin']]] as $routePrefix => [$path, $middleware]) {
    Route::prefix($path)->middleware($middleware)->name($routePrefix . '.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SupportController::class, 'index'])->name('index');
        Route::get('/{thread}', [\App\Http\Controllers\SupportController::class, 'index'])->whereNumber('thread')->name('show');
        Route::get('/{thread}/updates', [\App\Http\Controllers\SupportController::class, 'updates'])->name('updates');
        Route::post('/{thread}/messages', [\App\Http\Controllers\SupportController::class, 'send'])->name('send');
        Route::patch('/{thread}/read', [\App\Http\Controllers\SupportController::class, 'read'])->name('read');
        Route::post('/{thread}/typing', [\App\Http\Controllers\SupportController::class, 'typing'])->middleware('throttle:30,1')->name('typing');
    });
}

//orders
Route::post('/create/order', [OrderController::class, 'createOrder'])->name('order.create');


//manage content
Route::get('/admin/manage/content/index', [ManageContentController::class, 'index'])->middleware('auth', 'isAdmin')->name('admin.content.index');
    //sliders
    Route::get('/admin/manage/content/sliders', [ManageContentController::class, 'sliders'])->middleware('auth', 'isAdmin')->name('admin.content.sliders');
    Route::post('/slider1/upload', [ManageContentController::class, 'uploadS1'])->name('slider1.upload');
    Route::delete('/slider1/delete', [ManageContentController::class, 'deleteS1'])->name('slider1.delete');
    Route::post('/slider2/upload', [ManageContentController::class, 'uploadS2'])->name('slider2.upload');
    Route::delete('/slider2/delete', [ManageContentController::class, 'deleteS2'])->name('slider2.delete');
    Route::post('/slider3/upload', [ManageContentController::class, 'uploadS3'])->name('slider3.upload');
    Route::delete('/slider3/delete', [ManageContentController::class, 'deleteS3'])->name('slider3.delete');
    Route::post('/admin/manage/sliders/upload-details/{id}', [ManageContentController::class, 'uploadSliderDetails'])->middleware('auth', 'isAdmin')->name('admin.manage.sliders.upload-details');


    //offers
    Route::middleware(['auth', 'isAdmin'])->group(function () {
        foreach ([1, 2] as $slot) {
            Route::get('/admin/manage/content/offer' . $slot, [ManageContentController::class, 'offer'])
                ->defaults('slot', (string) $slot)->name('admin.content.offer' . $slot);
            Route::post('/admin/offer' . $slot . '/path-product', [ManageContentController::class, 'updateOffer'])
                ->defaults('slot', (string) $slot)->name('admin.content.offer' . $slot . '.path-product');
        }
    });



    //day deals
    Route::get('/admin/manage/content/dayDeals', [ManageContentController::class, 'dayDealsProducts'])->middleware('auth', 'isAdmin')->name('admin.content.dayDeals');


Route::get('/admin/settings/index', [SettingsContoller::class, 'index'])->middleware('auth', 'isAdmin')->name('admin.settings.index');
Route::put('/admin/settings/updateInfos', [SettingsContoller::class, 'updateAdminInfos'])->middleware('auth', 'isAdmin')->name('admin.settings.updateInfos');
Route::post('/admin/settings/updateEmailNotifs', [SettingsContoller::class, 'updateEmailNotifs'])->middleware('auth', 'isAdmin')->name('admin.settings.updateEmailNotifs');


Route::get('/admin/newsletter/index', [NewsletterController::class, 'index'])->middleware('auth', 'isAdmin')->name('admin.newsletter.index');
Route::delete('/admin/newsletter/destroy/{id}', [NewsletterController::class, 'destroy'])->middleware('auth', 'isAdmin')->name('admin.newsletter.destroy');
Route::post('/admin/newsletter/sendMail', [NewsletterController::class, 'sendMail'])->middleware('auth', 'isAdmin')->name('admin.newsletter.mail');
Route::get('/test', function(){
    return view('emails.newsletter');
});









//dolibarr
Route::get('/dolibarr/products/store', [DolibarrController::class, 'storeVisibleProductsToDatabase'])->name('dolibarr.products.store');

Route::get('/dolibarr/products', [DolibarrController::class, 'getProducts'])->name('dolibarr.products');
Route::get('/dolibarr/products/{id}',[DolibarrController::class, 'getProductDetails'])->name('dolibarr.products.details');

// Analytics Dashboard
Route::get('/admin/analytics', [\App\Http\Controllers\DashboardController::class, 'analytics'])->middleware('auth', 'isAdmin')->name('admin.analytics');
Route::get('/admin/analytics/export', [\App\Http\Controllers\DashboardController::class, 'exportCsv'])->middleware('auth', 'isAdmin')->name('admin.analytics.export');
Route::get('/admin/analytics/year', [\App\Http\Controllers\DashboardController::class, 'analyticsYear'])->middleware('auth', 'isAdmin')->name('admin.analytics.year');
Route::get('/admin/analytics/rows/{feed}', [\App\Http\Controllers\DashboardController::class, 'analyticsRows'])
    ->whereIn('feed', ['top_pages', 'visitors'])->middleware('auth', 'isAdmin')->name('admin.analytics.rows');

