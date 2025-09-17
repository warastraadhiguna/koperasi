@foreach($displayed_categories as $category)
<section class="product-area li-laptop-product pt-60 pb-45">
    <div class="container">
        <div class="row">
            <!-- Begin Li's Section Area -->
            <div class="col-lg-12">
                <div class="li-section-title">
                    <h2>
                        <span>{{ $category->name }}</span>
                    </h2>
                    {{-- <ul class="li-sub-category-list">
                        <li class="active"><a href="shop-left-sidebar.html">Prime Video</a></li>
                        <li><a href="shop-left-sidebar.html">Computers</a></li>
                        <li><a href="shop-left-sidebar.html">Electronics</a></li>
                    </ul> --}}
                </div>
                <div class="row">
                    <div class="product-active owl-carousel">
                        @foreach($category->products as $product)
                        <div class="col-lg-12">
                            <!-- single-product-wrap start -->
                            <div class="single-product-wrap">
                                <div class="product-image">
                                    <a href="single-product.html">
                                        <img src="{{  Storage::url(optional($product->productImages->first())->image) }}" alt="{{ $product->name }}">
                                    </a>
                                    @if($product->new_label === 1)                                         
                                        <span class="sticker">New</span>
                                    @endif
                                </div>
                                <div class="product_desc">
                                    <div class="product_desc_info">
                                        <div class="product-review">
                                            <h5 class="manufacturer">
                                                <a href="shop-left-sidebar.html">{{ $product->subcategory->name }}</a>
                                            </h5>
                                            <div class="rating-box">
                                                <ul class="rating">
                                                    @for($i = 0; $i < $product->rating; $i++)
                                                        <li><i class="fa fa-star-o"></i></li>
                                                    @endfor
                                                    @for($i = 5; $i > $product->rating; $i--)
                                                        <li class="no-star"><i class="fa fa-star-o"></i></li>
                                                    @endfor
                                                </ul>
                                            </div>
                                        </div>
                                        <h4><a class="product_name" href="single-product.html">{{ $product->name }}</a></h4>
                                        <div class="price-box">
                                            @if($product->original_price == 0)
                                                <span class="new-price">{{ 'Rp ' . number_format((int) $product->sale_price, 0, ',', '.') }}</span>
                                            @else
                                                <span class="new-price new-price-2">{{ 'Rp ' . number_format((int) $product->sale_price, 0, ',', '.') }}</span>
                                                <span class="old-price">{{ 'Rp ' . number_format((int) $product->original_price, 0, ',', '.') }}</span>
                                                <span class="discount-percentage">-{{ (($product->original_price-$product->sale_price)/$product->original_price) *100 }}%</span>
                                            @endif


                                        </div>
                                    </div>
                                    <div class="add-actions">
                                        <ul class="add-actions-link">
                                            <li class="add-cart active">
                                                <form class="wishlist-form" action="{{ route('transaction-detail.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="price" value="{{ $product->sale_price }}">
                                                    <input type="hidden" name="quantity" value="1">                                                                                                        
                                                    <button type="submit" class="links-details" title="Tambahkan ke Keranjang" aria-label="Tambahkan ke Keranjang">
                                                        + KERANJANG
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form class="wishlist-form" action="{{ route('wishlist.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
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
@endforeach