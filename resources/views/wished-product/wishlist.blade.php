@extends('layout.index')
@section('content')
    <!-- Li's Breadcrumb Area  -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="breadcrumb-content">
                <ul>
                    <li><a href="{{ url('/')}}">Home</a></li>
                    <li class="active">Wishlist</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Li's Breadcrumb Area End Here -->
    <div class="wishlist-area pt-60 pb-60">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="table-content table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="li-product-remove">Hapus</th>
                                    <th class="li-product-thumbnail">Gambar</th>
                                    <th class="cart-product-name">Nama</th>
                                    <th class="li-product-price">Harga</th>
                                    {{-- <th class="li-product-stock-status">Stock Status</th> --}}
                                    <th class="li-product-add-cart">Tambahkan ke Keranjang</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($wishedProducts as $key => $wishedProduct)
                                <tr>
                                    <td class="li-product-remove">
                                        <form action="{{ route("wishlist.destroy",  $wishedProduct)}}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Anda yakin menghapus data ini?')" type="submit" class="btn btn-danger btn-sm"><i class="fa fa-times"></i></button>      
                                        </form>  
                                    </td>
                                    <td class="li-product-thumbnail"><a href="#"><img src="{{  Storage::url(optional($wishedProduct->product->productImages->first())->image) }}" alt=""></a></td>
                                    <td class="li-product-name"><a href="#">{{ $wishedProduct->product->name }}</a></td>
                                    <td class="li-product-price"><span class="amount">{{ 'Rp ' . number_format((int) $wishedProduct->product->sale_price, 0, ',', '.') }}</span></td>
                                    {{-- <td class="li-product-stock-status"><span class="in-stock">in stock</span></td> --}}
                                    <td class="li-product-add-cart"><a href="#">Tambahkan</a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Wishlist Area End-->
@endsection