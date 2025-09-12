<div class="header-bottom header-sticky d-none d-lg-block d-xl-block">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Begin Header Bottom Menu Area -->
                <div class="hb-menu">
                    <nav>
                        <ul>                                          
                            <li class="no-arrow"><a href="{{ url('/')}}">Home</a></li>
                            <li class="megamenu-holder"><a href="shop-left-sidebar.html">Belanja</a>
                                <ul class="megamenu hb-megamenu">

                                    @foreach($categories as $key => $category)
                                        @if($category->navigation_displayed === 1)
                                            <li><a href="shop-left-sidebar.html">{{ $category->name }}</a>
                                                <ul>
                                                    @foreach($category->subcategories as $keySubcategory => $subcategory)
                                                        <li><a href="shop-3-column.html">{{ $subcategory->name }}</a></li> 
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @endif                                        
                                    @endforeach
                                </ul>
                            </li> 
                            <li class="no-arrow"><a href="{{ url('/about-us')}}">Tentang Kami</a></li>
                            <li class="no-arrow"><a href="{{ url('/contact-us')}}">Hubungi Kami</a></li>
                        </ul>
                    </nav>
                </div>
                <!-- Header Bottom Menu Area End Here -->
            </div>
        </div>
    </div>
</div>