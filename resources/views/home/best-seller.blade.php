<section class="product-area li-laptop-product li-trendding-products best-sellers pb-45">
    <div class="container">
        <div class="row">
            <!-- Begin Li's Section Area -->
            <div class="col-lg-12">
                <div class="li-section-title">
                    <h2>
                        <span>Bestsellers</span>
                    </h2>
                </div>
                <div class="row">
                    <div class="product-active owl-carousel">
                         @foreach($bestSellerProducts as $bestSellerProduct)
                        <div class="col-lg-12">
                            <!-- single-product-wrap start -->
                            <div class="single-product-wrap">
                                <div class="product-image">
                                    <a href="single-product.html">
                                        <img src="{{  Storage::url(optional($bestSellerProduct->product->productImages->first())->image) }}" alt="{{ $bestSellerProduct->product->name }}">
                                    </a>
                                    @if($bestSellerProduct->product->new_label === 1)                                         
                                        <span class="sticker">New</span>
                                    @endif
                                </div>
                                <div class="product_desc">
                                    <div class="product_desc_info">
                                        <div class="product-review">
                                            <h5 class="manufacturer">
                                                <a href="shop-left-sidebar.html">{{ $bestSellerProduct->product->subcategory->name }}</a>
                                            </h5>
                                            <div class="rating-box">
                                                <ul class="rating">
                                                    @for($i = 0; $i < $bestSellerProduct->product->rating; $i++)
                                                        <li><i class="fa fa-star-o"></i></li>
                                                    @endfor
                                                    @for($i = 5; $i > $bestSellerProduct->product->rating; $i--)
                                                        <li class="no-star"><i class="fa fa-star-o"></i></li>
                                                    @endfor
                                                </ul>
                                            </div>
                                        </div>
                                        <h4><a class="product_name" href="single-product.html">{{ $bestSellerProduct->product->name }}</a></h4>
                                        <div class="price-box">
                                            @if($bestSellerProduct->product->original_price == 0)
                                                <span class="new-price">{{ 'Rp ' . number_format((int) $bestSellerProduct->product->sale_price, 0, ',', '.') }}</span>
                                            @else
                                                <span class="new-price new-price-2">{{ 'Rp ' . number_format((int) $bestSellerProduct->product->sale_price, 0, ',', '.') }}</span>
                                                <span class="old-price">{{ 'Rp ' . number_format((int) $bestSellerProduct->product->original_price, 0, ',', '.') }}</span>
                                                <span class="discount-percentage">-{{ (($bestSellerProduct->product->original_price-$bestSellerProduct->product->sale_price)/$bestSellerProduct->product->original_price) *100 }}%</span>
                                            @endif


                                        </div>
                                    </div>
                                    <div class="add-actions">
                                        <ul class="add-actions-link">
                                            <li class="add-cart active">
                                                <form class="wishlist-form" action="{{ route('transaction-detail.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $bestSellerProduct->product->id }}">
                                                    <input type="hidden" name="price" value="{{ $bestSellerProduct->product->sale_price }}">
                                                    <input type="hidden" name="quantity" value="1">                                                                                                        
                                                    <button type="submit" class="links-details" title="Tambahkan ke Keranjang" aria-label="Tambahkan ke Keranjang">
                                                        + KERANJANG
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form class="wishlist-form" action="{{ route('wishlist.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $bestSellerProduct->product->id }}">
                                                    <button type="submit" class="links-details" title="Tambah ke Wishlist" aria-label="Tambah ke Wishlist">
                                                        <i class="fa fa-heart-o"></i>
                                                    </button>
                                                </form>
                                            </li>
                                            <li><a href="#" title="quick view" class="quick-view-btn" data-toggle="modal" data-target="#exampleModalCenter"><i class="fa fa-eye"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- single-product-wrap end -->
                        </div>   
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- Li's Section Area End Here -->
        </div>
    </div>
</section>