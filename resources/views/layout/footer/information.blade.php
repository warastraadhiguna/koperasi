<div class="footer-static-middle">
    <div class="container">
        <div class="footer-logo-wrap pt-50 pb-35">
            <div class="row">
                <!-- Begin Footer Logo Area -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-logo">
                        <img src="{{ Storage::url($company->image) }}" alt="{{ $company->name }}">
                        <p class="info">
                            {{ $company->description }}
                        </p>
                    </div>
                    <ul class="des">
                        <li>
                            <span>Address: </span>
                            {{ $company->address }} {{ $company->city }}
                        </li>
                        <li>
                            <span>Phone: </span>
                            <a href="#">{{ $company->phone }}</a>
                        </li>
                        <li>
                            <span>Email: </span>
                            <a href="{{ $company->email }}">{{ $company->email }}</a>
                        </li>
                    </ul>
                </div>
                <!-- Footer Logo Area End Here -->
                <!-- Begin Footer Block Area -->
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <div class="footer-block">
                        <h3 class="footer-block-title">Product</h3>
                        <ul>
                            <li><a href="#">Prices drop</a></li>
                            <li><a href="#">New products</a></li>
                            <li><a href="#">Best sales</a></li>
                            <li><a href="#">Contact us</a></li>
                        </ul>
                    </div>
                </div>
                <!-- Footer Block Area End Here -->
                <!-- Begin Footer Block Area -->
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <div class="footer-block">
                        <h3 class="footer-block-title">Tentang Kami</h3>
                        <ul>
                            <li><a href="#">Delivery</a></li>
                            <li><a href="#">Legal Notice</a></li>
                            <li><a href="#">About us</a></li>
                            <li><a href="#">Contact us</a></li>
                        </ul>
                    </div>
                </div>
                <!-- Footer Block Area End Here -->
                <!-- Begin Footer Block Area -->
                <div class="col-lg-4">
                    <div class="footer-block">
                        <h3 class="footer-block-title">Ikuti Kami</h3>
                        <ul class="social-link">
                            @if($company->google_maps)
                                <li class="gmaps">
                                    <a href="{{ $company->google_maps }}" data-toggle="tooltip" target="_blank" title="Gmaps">
                                        <i class="fa fa-map-marker"></i>
                                    </a>
                                </li>
                            @endif
                            @if($company->facebook)
                                <li class="facebook">
                                    <a href="{{ $company->facebook }}" data-toggle="tooltip" target="_blank" title="Facebook">
                                        <i class="fa fa-facebook"></i>
                                    </a>
                                </li>
                            @endif
                            @if($company->youtube)
                                <li class="youtube">
                                    <a href="{{ $company->youtube }}" data-toggle="tooltip" target="_blank" title="Youtube">
                                        <i class="fa fa-youtube"></i>
                                    </a>
                                </li>
                            @endif       
                            @if($company->instagram)                                                 
                                <li class="instagram">
                                    <a href="{{ $company->instagram }}" data-toggle="tooltip" target="_blank" title="Instagram">
                                        <i class="fa fa-instagram"></i>
                                    </a>
                                </li>
                            @endif                               
                        </ul>
                    </div>
                    <!-- Begin Footer Newsletter Area -->
                    {{-- <div class="footer-newsletter">
                        <h4>Sign up to newsletter</h4>
                        <form action="#" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="footer-subscribe-form validate" target="_blank" novalidate>
                            <div id="mc_embed_signup_scroll">
                                <div id="mc-form" class="mc-form subscribe-form form-group" >
                                <input id="mc-email" type="email" autocomplete="off" placeholder="Enter your email" />
                                <button  class="btn" id="mc-submit">Subscribe</button>
                                </div>
                            </div>
                        </form>
                    </div> --}}
                    <!-- Footer Newsletter Area End Here -->
                </div>
                <!-- Footer Block Area End Here -->
            </div>
        </div>
    </div>
</div>