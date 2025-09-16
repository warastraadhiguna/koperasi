<?php

namespace App\Http\Controllers;

use App\Http\Requests\WishedProductRequest;
use App\Models\WishedProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class WishedProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('wished-product.wishlist');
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
    public function store(WishedProductRequest $request)
    {
        WishedProduct::firstOrCreate([
            'user_id'    => $request->user()->id,
            'product_id' => $request->string('product_id'),
        ]);

        Alert::success('Sukses', 'Data berhasil ditambah.');

        return back();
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
    public function destroy(WishedProduct $wishedProduct)
    {
        abort_unless($wishedProduct->user_id === Auth::id(), 403);

        $wishedProduct->delete();
        Alert::success('Sukses', 'Data berhasil dihapus.');
        return back();
    }
}
