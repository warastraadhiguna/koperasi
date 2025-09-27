@extends('layout.index')
@section('content')
    <!-- Li's Breadcrumb Area  -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="breadcrumb-content">
                <ul>
                    <li><a href="{{ url('/')}}">Home</a></li>
                    <li class="active">Akun</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Begin Login Content Area -->
    <div class="page-section mb-60">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <form action="{{ route('user.update', Auth::user()) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="login-form">
                            <h4 class="login-title">Detail Akun</h4>
                            <div class="row">
                                <div class="col-md-6 mb-20">
                                    <label>NIK</label>
                                    <input class="form-control mb-0" type="text" placeholder="NIK" name="resident_identification_number" required maxlength="100" pattern="[A-Za-z0-9]+" readonly value="{{ Auth::user()->resident_identification_number }}"/>
                                    @error('resident_identification_number') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>                                
                                <div class="col-md-6 mb-20">
                                    <label>Nama</label>
                                    <input class="form-control mb-0" type="text" placeholder="Nama" name="name" required maxlength="100" pattern="[A-Za-z0-9]+" autocomplete="name" value="{{ Auth::user()->name }}" readonly/>
                                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-6 mb-20">
                                    <label>No Handphone</label>
                                    <input class="form-control mb-0" type="text" readonly placeholder="Handphone" name="phone" required maxlength="20" pattern="^\+?\d{8,20}$" inputmode="tel" autocomplete="tel"  value="{{ Auth::user()->phone  }}">
                                    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>                                
                                <div class="col-md-6 mb-20">
                                    <label>Email Address</label>
                                    <input class="form-control mb-0" type="email" readonly placeholder="Email" name="email" value="{{ Auth::user()->email  }}">
                                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror                                    
                                </div>
                                <div class="col-md-6 mb-20">
                                    <label>Password</label>
                                    <input class="form-control mb-0" type="password" placeholder="Password (kosongi jika tidak mengubah)" name="password">
                                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>                                
                                <div class="col-md-6 mb-20">
                                    <label>Alamat</label>                              
                                    <textarea class="form-control mb-0"  maxlength="2000" placeholder="Alamat" name="address">{{ Auth::user()->address  }}</textarea>
                                    @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>                                
                                <div class="col-md-6 mb-20">
                                    <label>Konfirmasi Password</label>
                                    <input class="form-control mb-0" type="password" placeholder="Konfirmasi Password" name="retype_password">
                                    @error('retype_password') <small class="text-danger">{{ $message }}</small> @enderror                                    
                                </div>
                                <div class="col-12">
                                    <button class="register-button mt-0" type="submit">Simpan</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Login Content Area End Here -->
@endsection    