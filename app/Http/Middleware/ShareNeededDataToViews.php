<?php

namespace App\Http\Middleware;

use App\Enums\TransactionStatusEnum;
use App\Models\Transaction;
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

        $activeTransaction  = $userId
            ? Transaction::with("transactionDetails", "transactionDetails.product", "transactionDetails.product.productImages")->where([["user_id",  $userId ], ["transaction_status_id", TransactionStatusEnum::Order->value]])->first()
            : null;

        View::share('activeDetailTransactionCount', $activeTransaction?->transactionDetails->count() ?? 0);
        View::share('activeTransaction', $activeTransaction);

        View::share('wishedProducts', $wishedProducts);
        View::share('wishedProductsCount', count($wishedProducts));
        return $next($request);


    }
}
