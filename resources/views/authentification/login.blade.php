@extends('layout.index')
@section('content')
    <!-- Li's Breadcrumb Area  -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="breadcrumb-content">
                <ul>
                    <li><a href="{{ url('/')}}">Home</a></li>
                    <li class="active">Login</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Li's Breadcrumb Area End Here -->
    <!-- Begin Login Content Area -->
    <div class="page-section mb-60 mt-10">
        <div class="container">
            <div class="row  justify-content-center">
                <div class="col-sm-12 col-md-12 col-xs-12 col-lg-6 mb-30">
                    <!-- Login Form s-->
                    <form action="{{ route('login.store') }}" method="POST" class="login-form">
                        @csrf
                        <h4 class="login-title">Login</h4>
                        <div class="row">
                            <div class="col-12 mb-20">
                                <label>Email Address*</label>
                                <input class="mb-0" type="email" name="email" value="{{ old('email') }}" required placeholder="Email Address">
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-12 mb-20">
                                <label>Password*</label>
                                <input class="mb-0" type="password" name="password" required placeholder="Password">
                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-12">
                                <button class="register-button mt-0" type="submit">Login</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection