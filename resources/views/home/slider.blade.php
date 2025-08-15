<div class="slider-with-banner">
    <div class="container">
        <div class="row">
            <!-- Begin Slider Area -->
            <div class="col-lg-8 col-md-8">
                <div class="slider-area">
                    <div class="slider-active owl-carousel">
                        @foreach($sliders as $index => $slider)
                            <!-- Begin Single Slide Area -->
                            <div class="single-slide align-center-left  animation-style-0{{ ($index % 2) + 1 }} bg-slide" style="background-image: url('{{ Storage::url($slider->image) }}')">
                                <div class="slider-progress"></div>
                                <div class="slider-content">
                                    <h5><span>{{ $slider->text1 }}</span></h5>
                                    <h2>{{ $slider->title }}</h2>
                                    <h3> {{ $slider->text2 }}</h3>
                                    <div class="default-btn slide-btn">
                                        <a class="links" href="shop-left-sidebar.html">Shopping Now</a>
                                    </div>
                                </div>
                            </div>
                            <!-- Single Slide Area End Here -->
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- Slider Area End Here -->
            <!-- Begin Li Banner Area -->
            <div class="col-lg-4 col-md-4 text-center pt-xs-30">
                @if(sizeof($mainBanners)>0)
                    <div class="li-banner">
                        <a href="#">
                            <img src="{{ Storage::url($mainBanners[0]->image) }}" alt="{{ $mainBanners[0]->title }}">
                        </a>
                    </div>
                @endif
                @if(sizeof($mainBanners)>0 && isset($mainBanners[1]))
                    <div class="li-banner mt-15 mt-sm-30 mt-xs-30">
                        <a href="#">
                            <img src="{{ Storage::url($mainBanners[1]->image) }}" alt="{{ $mainBanners[1]->title }}">
                        </a>
                    </div>                
                @endif
            </div>
            <!-- Li Banner Area End Here -->
        </div>
    </div>
</div>