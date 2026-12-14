<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\HomepageOffer;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SubCategory;
use App\Support\HomepageSlides;
use App\Support\StorefrontPricing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;


class ManageContentController extends Controller
{
    public function index()
    {
        $slides = HomepageSlides::current();
        $offers = StorefrontPricing::offers()->load('product.images');
        $dealQuery = Product::where('dayDeals', true);
        $dealCount = $dealQuery->count();
        $dayDeals = $dealQuery->with('images')->orderBy('id')->limit(6)->get();

        return view('admin.manage_content.index', compact('slides', 'offers', 'dayDeals', 'dealCount'));
    }

    public function sliders(){
        $products = Product::all();
        $slider1Setting = Setting::where('subject', 'content-slider-1')->first();
        $slider2Setting = Setting::where('subject', 'content-slider-2')->first();
        $slider3Setting = Setting::where('subject', 'content-slider-3')->first();

        return view('admin.manage_content.sliders.sliders', compact('products', 'slider1Setting', 'slider2Setting', 'slider3Setting'));
    }

    public function uploadSliderDetails(Request $request, $id){
        try{
            $validated = $request->validate([
                'title' => 'nullable|string|max:255',
                'description' => 'nullable|string|max:255',
                'button_name' => 'nullable|string|max:100',
            ]);

            $oldSetting = Setting::where('subject', 'content-slider-'.$id)->first();

            if($oldSetting){
                $oldSetting->delete();
            }

            $setting = new Setting();
            $setting->subject = 'content-slider-'.$id;
            $setting->content = $request->product_id;
            $setting->optional_content_1 = $request->title;
            $setting->optional_content_2 = $request->description;
            $setting->optional_content_3 = $request->button_name;
            $setting->save();

            return redirect()->back()->with('success', 'Détails Ajoutés avec succès');
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Une erreur est survenue lors d\'ajout des détails !');
        }
    }

    public function offer(string $slot)
    {
        $subject = HomepageOffer::SUBJECTS[$slot];
        $offers = StorefrontPricing::offers();
        $offer = $offers->get($subject) ?? new HomepageOffer(['subject' => $subject]);
        $otherOffer = $offers->first(fn (HomepageOffer $candidate) => $candidate->subject !== $subject);
        $products = Product::with('images')->orderBy('name')->get();

        return view('admin.manage_content.offers.layout', compact('products', 'offer', 'otherOffer', 'slot'));
    }

    public function updateOffer(Request $request, string $slot)
    {
        $data = $request->validate([
            'product_id' => 'nullable|integer|exists:products,id',
            'title' => 'nullable|string|max:110',
            'description' => 'nullable|string|max:180',
            'button' => 'nullable|string|max:45',
            'discount' => 'nullable|integer|min:0|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072|dimensions:max_width=2400,max_height=2400',
            'remove_image' => 'sometimes|boolean',
        ]);

        $subject = HomepageOffer::SUBJECTS[$slot];
        $directory = public_path(HomepageOffer::IMAGE_DIRECTORY);
        $uploaded = $request->file('image');
        $filename = $uploaded?->hashName();

        try {
            if ($uploaded) {
                File::ensureDirectoryExists($directory);
                $uploaded->move($directory, $filename);
            }

            $replaced = DB::transaction(function () use ($data, $subject, $filename) {
                $offer = HomepageOffer::where('subject', $subject)->latest('id')->lockForUpdate()->first()
                    ?? new HomepageOffer(['subject' => $subject]);
                $previous = $offer->imageFile();
                $image = $filename ?? (!empty($data['remove_image']) ? null : $previous);
                $offer->fill([
                    'content' => $data['product_id'] ?? null,
                    'optional_content_1' => $data['title'] ?? null,
                    'optional_content_2' => $data['description'] ?? null,
                    'optional_content_3' => [
                        'discount' => isset($data['discount']) ? (int) $data['discount'] : null,
                        'button' => $data['button'] ?? null,
                        'image' => $image,
                    ],
                ])->save();

                return $previous !== $image ? $previous : null;
            }, 3);
        } catch (\Throwable $exception) {
            if ($filename) {
                File::delete($directory . DIRECTORY_SEPARATOR . $filename);
            }
            report($exception);

            return back()->withInput()->with('error', 'L’offre n’a pas pu être enregistrée.');
        }

        if ($replaced) {
            File::delete($directory . DIRECTORY_SEPARATOR . $replaced);
        }

        return redirect()->route('admin.content.offer' . $slot)->with('success', 'Offre enregistrée.');
    }

    public function dayDealsProducts(){
        $products = Product::where('dayDeals', true)->get();
        $categories = Category::all();
        $subCategories = SubCategory::all();
        $brands = Brand::all();

        return view('admin.manage_content.dayDeals.index', compact('products', 'categories', 'subCategories', 'brands'));
    }


    public function uploadS1(Request $request){
        if ($request->hasFile('slider1')) {
            $imageName = "img_01.png";
            $request->file('slider1')->move(public_path('assets/user/images/slider/electronic/'), $imageName);
        }
    }

    public function deleteS1()
    {
        if(File::exists(public_path('assets/user/images/slider/electronic/img_01.png'))){
            File::delete(public_path('assets/user/images/slider/electronic/img_01.png'));
        }
    }

    public function uploadS2(Request $request){
        if ($request->hasFile('slider2')) {
            $imageName = "img_02.png";
            $request->file('slider2')->move(public_path('assets/user/images/slider/electronic/'), $imageName);
        }
    }

    public function deleteS2()
    {
        if(File::exists(public_path('assets/user/images/slider/electronic/img_02.png'))){
            File::delete(public_path('assets/user/images/slider/electronic/img_02.png'));
        }
    }

    public function uploadS3(Request $request){
        if ($request->hasFile('slider3')) {
            $imageName = "img_03.png";
            $request->file('slider3')->move(public_path('assets/user/images/slider/electronic/'), $imageName);
        }
    }

    public function deleteS3()
    {
        if(File::exists(public_path('assets/user/images/slider/electronic/img_03.png'))){
            File::delete(public_path('assets/user/images/slider/electronic/img_03.png'));
        }
    }
}
