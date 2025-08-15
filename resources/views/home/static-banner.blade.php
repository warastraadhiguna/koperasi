@if(sizeof($mainBanners)>2)    
    <div class="li-static-banner">
        <div class="container">
            <div class="row">            
                @if(isset($mainBanners[2]))
                    <!-- Begin Single Banner Area -->
                    <div class="col-lg-4 col-md-4 text-center  mx-auto">
                        <div class="single-banner">
                            <a href="#">
                                <img src="{{ Storage::url($mainBanners[2]->image) }}" alt="{{ $mainBanners[2]->title }}">
                            </a>
                        </div>
                    </div>
                    <!-- Single Banner Area End Here -->
                @endif
                @if( isset($mainBanners[3]))
                    <!-- Begin Single Banner Area -->
                    <div class="col-lg-4 col-md-4 text-center mx-auto">
                        <div class="single-banner">
                            <a href="#">
                                <img src="{{ Storage::url($mainBanners[3]->image) }}" alt="{{ $mainBanners[3]->title }}">
                            </a>
                        </div>
                    </div>
                    <!-- Single Banner Area End Here -->
                @endif
                @if(isset($mainBanners[4]))
                    <!-- Begin Single Banner Area -->
                    <div class="col-lg-4 col-md-4 text-center mx-auto">
                        <div class="single-banner">
                            <a href="#">
                                <img src="{{ Storage::url($mainBanners[4]->image) }}" alt="{{ $mainBanners[4]->title }}">
                            </a>
                        </div>
                    </div>
                    <!-- Single Banner Area End Here -->
                @endif
            </div>
        </div>
    </div>
@endif