@extends('layout.index')
@section('content')
    <!-- Begin Slider With Banner Area -->
    @include('home.slider');
    <!-- Slider With Banner Area End Here -->
    <!-- Begin Product Area -->
    @include('home.product-area');
    <!-- Product Area End Here -->
    <!-- Begin Li's Static Banner Area -->
    @include('home.static-banner');
    <!-- Li's Static Banner Area End Here -->
    <!-- Begin Li's Laptop Product Area -->
    @include('home.product-area-category');
    <!-- Li's Laptop Product Area End Here --> 
    <!-- Begin Li's Static Home Area -->
    @include('home.static-home');
    <!-- Li's Static Home Area End Here -->
    <!-- Begin Li's Trending Product Area -->
    {{-- @include('home.trending'); --}}
    <!-- Li's Trending Product Area End Here -->
    <!-- Begin Li's Trendding Products Area -->
    @if(sizeof($bestSellerProducts)>0)
        @include('home.best-seller');
    @endif 
    <!-- Li's Trendding Products Area End Here -->
    <!-- Begin Quick View | Modal Area -->
    @include('home.quick-view-modal');
    <!-- Quick View | Modal Area End Here -->
@endsection