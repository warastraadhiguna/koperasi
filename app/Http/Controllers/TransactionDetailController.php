<?php

namespace App\Http\Controllers;

use App\Enums\TransactionStatusEnum;
use App\Http\Requests\TransactionDetailRequest;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\WishedProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class TransactionDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TransactionDetailRequest $request)
    {
        $productId = $request->string('product_id');
        $transaction = Transaction::where([["user_id", Auth::id()], ["transaction_status_id", TransactionStatusEnum::Order->value]])->firstOrCreate(['user_id' => Auth::id()]);

        $data = [
            'transaction_id' => $transaction->id,
            'product_id' => $request->string('product_id'),
            'quantity' => 1,
            'price' => $request->string('price')
        ];
        $transactionDetail = TransactionDetail::where([["transaction_id", $transaction->id], ["product_id", $productId]])->first();
        if ($transactionDetail) {
            $transactionDetail->increment("quantity");
        } else {
            TransactionDetail::create($data);
        }

        $wishedProduct = WishedProduct::where([["user_id", Auth::id()], ["product_id", $productId]])->first();
        if ($wishedProduct) {
            $wishedProduct->delete();
        }

        Alert::success('Sukses', 'Data berhasil ditambahkan.');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TransactionDetail $transactionDetail)
    {
        $transactionDetail->delete();
        Alert::success('Sukses', 'Data berhasil dihapus.');
        return back();
    }
}