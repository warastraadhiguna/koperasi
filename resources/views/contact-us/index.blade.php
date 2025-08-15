@extends('layout.index')
@section('content')
<!-- Begin Li's Breadcrumb Area -->
<div class="breadcrumb-area">
    <div class="container">
        <div class="breadcrumb-content">
            <ul>
                <li><a href="{{ url("/") }}">Home</a></li>
                <li class="active">Hubungi Kami</li>
            </ul>
        </div>
    </div>
</div>
<!-- Li's Breadcrumb Area End Here -->     
<!-- Begin Contact Main Page Area -->
<div class="contact-main-page mt-60 mb-40 mb-md-40 mb-sm-40 mb-xs-40">
    <div class="container mb-60">
        
        {!! $company->google_maps_embed !!}
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-5 offset-lg-1 col-md-12 order-1 order-lg-2">
                <div class="contact-page-side-content">
                    <h3 class="contact-page-title">Hubungi Kami</h3>
                    <p class="contact-page-message mb-25"></p>
                    <div class="single-contact-block">
                        <h4><i class="fa fa-fax"></i> Alamat</h4>
                        <p>{{ $company->address }} – {{ $company->city }}</p>
                    </div>
                    <div class="single-contact-block">
                        <h4><i class="fa fa-phone"></i> Telepon</h4>
                        <p>{{ $company->phone }}</p> 
                    </div>
                    <div class="single-contact-block last-child">
                        <h4><i class="fa fa-envelope-o"></i> Email</h4>
                        <p>{{ $company->email }}</p> 
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 order-2 order-lg-1">
                <div class="contact-form-content pt-sm-55 pt-xs-55">
                    <h3 class="contact-page-title">Kirim Pesan Kepada Kami</h3>

                    <div class="contact-form">
                        <form id="contact-form-safe" action="{{ url('/send-message') }}" method="post" novalidate>
                            @csrf

                            {{-- Honeypot: bot biasanya akan isi ini --}}
                            <div style="position:absolute;left:-5000px;" aria-hidden="true">
                                <label>Website</label>
                                <input type="text" name="website" tabindex="-1" autocomplete="off">
                            </div>
                            {{-- Time trap --}}
                            <input type="hidden" name="form_started_at" value="{{ now()->timestamp }}">

                            <div class="form-group">
                                <label for="customerName">Nama Anda <span class="required">*</span></label>
                                <input type="text" id="customerName" name="customerName"
                                required maxlength="100"
                                pattern="[A-Za-z0-9]+" 
                                autocomplete="name" value="{{ old('customerName') }}" />
                                @error('customerName') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group">
                                <label for="customerPhone">No Telepon <span class="required">*</span></label>
                                <input type="tel" id="customerPhone" name="customerPhone"
                                    required maxlength="20"
                                    pattern="^\+?\d{8,20}$"
                                    inputmode="tel" autocomplete="tel"  value="{{ old('customerPhone') }}"/>
                                @error('customerPhone') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group">
                                <label for="contactSubject">Tujuan <span class="required">*</span></label>
                                <input type="text" id="contactSubject" name="contactSubject"
                                    required maxlength="120"
                                    placeholder="Misal : pendaftaran akun" value="{{ old('contactSubject') }}"/>
                                @error('contactSubject') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group mb-30">
                                <label for="contactMessage">Pesan</label>
                                <textarea id="contactMessage" name="contactMessage" maxlength="2000"
                                        placeholder="Tulis pesan Anda (maks 2000 karakter)">{{ old('contactMessage') }}</textarea>
                                @error('contactMessage') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group">
                                <button type="submit" id="submit" class="li-btn-3">Kirim</button>
                            </div>

                            @if (session('success'))
                                <div class="alert alert-success mt-2">{{ session('success') }}</div>
                            @endif
                        </form>

                    </div>
                    <p class="form-messege"></p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact Main Page Area End Here -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('submit');
    
    // Saat tombol di-klik, simpan info
    btn.addEventListener('click', function () {
        localStorage.setItem('scrollToSubmit', '1');
    });

    // Saat halaman dimuat ulang, cek dan scroll
    if (localStorage.getItem('scrollToSubmit') === '1') {
        btn.scrollIntoView({ behavior: 'smooth', block: 'center' });
        localStorage.removeItem('scrollToSubmit');
    }
});
</script>

@endsection