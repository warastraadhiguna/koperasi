<?php

namespace App\Http\Middleware;

use App\Models\WishedProduct;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareNeededDataToViews
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userId = Auth::id();

        $wishedProducts = $userId
            ? WishedProduct::with("product")->where('user_id', $userId)->get()
            : [];

        // variabel global untuk semua view (navbar, dst.)
        View::share('wishedProducts', $wishedProducts);
        View::share('wishedProductsCount', count($wishedProducts));
        return $next($request);
    }
}
