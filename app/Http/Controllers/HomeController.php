<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Category;
use App\Models\MainBanner;
use App\Models\Message;
use App\Models\Product;
use App\Models\Slider;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'sliders' => Slider::query()->orderBy('index')->where('index', ">", 0)->get(),
            'mainBanners' => MainBanner::query()->orderBy('index')->where('index', ">", 0)->limit(5)->get(),
            'newProducts' => Product::where('index', ">", 0)->where('new_label', 1)->orderBy('index')->get(),
            'featuredProducts' => Product::query()->where('index', ">", 0)->where('featured_product', 1)->orderBy('index')->get(),
            'bestSellerProducts' => TransactionDetail::query()
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->with(['product', 'product.productImages'])
            ->whereHas(
                'transaction',
                fn ($q) =>
                $q->where('transaction_status_id', '>', 1)
            )
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get(),
            'displayed_categories' => Category::with("products", "products.subcategory")->orderBy('index')->where('index', ">", "0")->where('landing_page_displayed', 1)->get(),
        ];
        return view('home.index', $data);
    }

    public function aboutUs()
    {
        return view('about-us.index');
    }

    public function contactUs()
    {
        return view('contact-us.index');
    }

    public function sendMessage(ContactRequest $request)
    {
        $started = Carbon::createFromTimestamp($request->integer('form_started_at', now()->timestamp));
        if (now()->diffInSeconds($started) > -2) {
            Alert::warning('Peringatan', 'Data dalam antrian. Mohon tunggu 1 menit lagi');

            return back();
        }

        Message::create([
            'name' => $request->string('customerName'),
            'phone' => $request->string('customerPhone'),
            'subject' => $request->string('contactSubject'),
            'message' => $request->string('contactMessage', '')
        ]);

        Alert::success('Sukses', 'Pesan Anda telah terkirim.');

        return back();
    }
}
