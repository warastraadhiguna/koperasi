<div class="header-middle pl-sm-0 pr-sm-0 pl-xs-0 pr-xs-0">
    <div class="container">
        <div class="row">
            <!-- Begin Header Logo Area -->
            <div class="col-lg-3">
                <div class="logo pb-sm-30 pb-xs-30">
                    <a href="{{ route('home') }}">
                        <img src="{{ Storage::url($company->image) }}" alt="">
                    </a>
                </div>
            </div>
            <!-- Header Logo Area End Here -->
            <!-- Begin Header Middle Right Area -->
            <div class="col-lg-9 pl-0 ml-sm-15 ml-xs-15">
                <!-- Begin Header Middle Searchbox Area -->
                <form action="#" class="hm-searchbox">
                    <select class="nice-select select-search-category">
                        <option value="">All</option>                         
                        @foreach($categories as $key => $category)
                            <option value="10">{{ $category->name }}</option>
                            @foreach($category->subcategories as $keySubcategory => $subcategory)
                                @if($subcategory->index > 0)
                                    <option value="20">- - - -  {{ $subcategory->name }}</option>  
                                @endif                                
                            @endforeach             
                        @endforeach 
                    </select>
                    <input type="text" placeholder="Cari produk lalu tekan enter ...">
                    <button class="li-btn" type="submit"><i class="fa fa-search"></i></button>
                </form>
                <!-- Header Middle Searchbox Area End Here -->
                <!-- Begin Header Middle Right Area -->
                <div class="header-middle-right">
                    <ul class="hm-menu">
                        <!-- Begin Header Middle Wishlist Area -->
                        <li class="hm-wishlist">
                            <a href="{{ url('/wishlist')}}">
                                <span class="cart-item-count wishlist-item-count">{{ $wishedProductsCount }}</span>
                                <i class="fa fa-heart-o"></i>
                            </a>
                        </li>
                        <!-- Header Middle Wishlist Area End Here -->
                        <!-- Begin Header Mini Cart Area -->
                        <li class="hm-minicart">
                            <div class="hm-minicart-trigger">
                                <span class="item-icon"></span>
                                <span class="item-text">Keranjang
                                    <span class="cart-item-count">{{  $activeDetailTransactionCount}}</span>
                                </span>
                            </div>
                            <span></span>
                            <div class="minicart">
                                <?php 
                                    $subtotal = 0;    
                                ?>
                                @if($activeTransaction)
                                <ul class="minicart-product-list">
                                    @foreach($activeTransaction->transactionDetails as $key => $transactionDetail)
                                    <li>
                                        <a href="single-product.html" class="minicart-product-image">
                                            <img src="{{  Storage::url(optional($transactionDetail->product->productImages->first())->image) }}" alt="{{ $transactionDetail->product->name }}">
                                        </a>
                                        <div class="minicart-product-details">
                                            <h6><a href="single-product.html">{{ $transactionDetail->product->name }}</a></h6>
                                            <span>{{ 'Rp ' . number_format((int) $transactionDetail->product->sale_price, 0, ',', '.') }} x {{ $transactionDetail->quantity }}</span>
                                        </div>
                                        <form action="{{ route("transaction-detail.destroy",  $transactionDetail)}}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button  title="Remove" type="submit" class="btn  btn-sm d-inline-flex align-items-center justify-content-center"><i class="fa fa-close" ></i></button>      
                                        </form> 
                                    </li>
                                    <?php 
                                         $subtotal +=  $transactionDetail->product->sale_price * $transactionDetail->quantity;
                                    ?>
                                    @endforeach
                                </ul>
                                @endif
                                <p class="minicart-total">SUBTOTAL: <span>{{ 'Rp ' . number_format((int) $subtotal, 0, ',', '.') }}</span></p>
                                <div class="minicart-button">
                                    <a href="{{ route("transaction.index") }}" class="li-button li-button-fullwidth li-button-dark">
                                        <span>Lihat Semua Keranjang</span>
                                    </a>
                                    {{-- <a href="checkout.html" class="li-button li-button-fullwidth">
                                        <span>Checkout</span>
                                    </a> --}}
                                </div>
                            </div>
                        </li>
                        <!-- Header Mini Cart Area End Here -->
                    </ul>
                </div>
                <!-- Header Middle Right Area End Here -->
            </div>
            <!-- Header Middle Right Area End Here -->
        </div>
    </div>
</div>