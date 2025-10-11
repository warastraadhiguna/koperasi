<div class="header-top">
    <div class="container">
        <div class="row">
            <!-- Begin Header Top Left Area -->
            <div class="col-lg-3 col-md-4">
                <div class="header-top-left">
                    <ul class="phone-wrap">
                        <li><span>Hubungi : </span><a href="https://wa.me/{{ $company->phone  }}" target="_blank">{{ $company->phone }}</a></li>
                    </ul>
                </div>
            </div>
            <!-- Header Top Left Area End Here -->
            <!-- Begin Header Top Right Area -->
            <div class="col-lg-9 col-md-8">
                <div class="header-top-right">
                    <ul class="ht-menu">
                        <!-- Begin Setting Area -->
                        <li>
                            <div class="ht-setting-trigger"><span>{{ Auth::check()? Auth::user()->name : "Setting" }}</span></div>
                            <div class="setting ht-setting">
                                <ul class="ht-setting-list">
                                    @auth
                                    <li><a href="{{ route("user.index") }}">Akun</a></li>
                                    <li><a href="{{ route("transaction.all") }}">Semua Pembelian</a></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                                <button class="register-button mt-0" type="submit">Logout</button>
                                            </div>
                                        </form>
                                    </li>
                                    @endauth
                                    @guest
                                        <form action="{{ route("login") }}" method="GET">
                                            <input type="submit" class="register-button mt-0" value="Login" />
                                        </form>
                                        </li>
                                    @endguest
                                </ul>
                            </div>
                        </li>
                        <!-- Setting Area End Here -->
                        <!-- Begin Currency Area -->
                        {{-- <li>
                            <span class="currency-selector-wrapper">Currency :</span>
                            <div class="ht-currency-trigger"><span>USD $</span></div>
                            <div class="currency ht-currency">
                                <ul class="ht-setting-list">
                                    <li><a href="#">EUR €</a></li>
                                    <li class="active"><a href="#">USD $</a></li>
                                </ul>
                            </div>
                        </li> --}}
                        <!-- Currency Area End Here -->
                        <!-- Begin Language Area -->
                        {{-- <li>
                            <span class="language-selector-wrapper">Language :</span>
                            <div class="ht-language-trigger"><span>English</span></div>
                            <div class="language ht-language">
                                <ul class="ht-setting-list">
                                    <li class="active"><a href="#"><img src="images/menu/flag-icon/1.jpg" alt="">English</a></li>
                                    <li><a href="#"><img src="images/menu/flag-icon/2.jpg" alt="">Français</a></li>
                                </ul>
                            </div>
                        </li> --}}
                        <!-- Language Area End Here -->
                    </ul>
                </div>
            </div>
            <!-- Header Top Right Area End Here -->
        </div>
    </div>
</div>