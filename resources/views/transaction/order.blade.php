@extends('layout.index')
@section('content')
    <!-- Li's Breadcrumb Area  -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="breadcrumb-content">
                <ul>
                    <li><a href="{{ url('/')}}">Home</a></li>
                    <li class="active">Pesanan</li>
                </ul>
            </div>
        </div>
    </div>

    @if($activeTransaction)
    <!--Checkout Area Strat-->
    <div class="checkout-area pt-60 pb-30">
        <div class="container">
            <form action="{{ route('order-list.store') }}" method="POST" id="checkout-form">
                @csrf  
                <div class="row">
                    <div class="col-lg-6 col-12">
                        <div class="checkbox-form">
                            <h3>Detail Pemesan</h3>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Nama</label>
                                        <input placeholder="" type="text" value="{{ Auth::user()->name }}" readonly>
                                    </div>
                                </div>          
                                <div class="col-md-6">
                                    <div class="checkout-form-list">
                                        <label>Email Address</label>
                                        <input placeholder="" type="email" readonly value="{{ Auth::user()->email }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkout-form-list">
                                        <label>No Handphone</label>
                                        <input type="text"  value="{{ Auth::user()->phone }}" disabled>
                                    </div>
                                </div>                                                    
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Alamat</label>
                                        <input placeholder="alamat" name="address" type="text" value="{{ Auth::user()->address  }}" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="different-address">
                                <div class="ship-different-title">
                                    <h3>
                                        <label> Klik jika tujuan kirim adalah sama. </label>
                                        <input id="copy-address" type="checkbox" name="same_address" onclick="copyDeleteData()">
                                    </h3>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="checkout-form-list">
                                            <label>Nama <span class="required">*</span></label>
                                            <input class="form-control"
                                                name="ship_name"
                                                type="text"
                                                maxlength="200"
                                                pattern="[A-Za-z0-9\s\.\-']+"
                                                required
                                                >
                                            @error('ship_name') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="checkout-form-list">
                                            <label>No Handphone <span class="required">*</span></label>
                                            <input class="form-control"
                                                name="ship_phone"
                                                type="text"
                                                maxlength="20"
                                                inputmode="tel"
                                                pattern="^\+?\d{8,20}$"
                                                required>
                                            @error('ship_phone') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="checkout-form-list">
                                            <label>Alamat <span class="required">*</span></label>
                                            <textarea class="form-control"
                                                    name="ship_address"
                                                    rows="3"
                                                    maxlength="2000" required></textarea>
                                            @error('ship_address') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                    </div>                                   
                                </div>
                                <div class="order-notes">
                                    <div class="checkout-form-list">
                                        <label>Catatan</label>
                                        <textarea class="form-control"
                                                name="note"
                                                id="checkout-mess"
                                                cols="30"
                                                rows="4"
                                                maxlength="2000"></textarea>
                                        @error('note') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="your-order">
                            <h3>Pesanan Anda</h3>
                            <?php 
                                $subtotal = 0;    
                            ?>
                            <div class="your-order-table table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="cart-product-name">Nama Barang</th>
                                            <th class="cart-product-name">Harga</th>
                                            <th class="cart-product-name">Total</th>   
                                            <th class="cart-product-total">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($activeTransaction->transactionDetails as $transactionDetail)
                                        <tr class="cart_item">
                                            <td class="cart-product-name">{{ $transactionDetail->product->name }}</td>
                                            <td class="cart-product-name">{{ number_format((int) $transactionDetail->product->sale_price, 0, ',', '.') }}</td>
                                            <td class="cart-product-name">{{ $transactionDetail->quantity }}</td>                                    
                                            <td class="cart-product-total"><span class="amount">{{ number_format((int) $transactionDetail->product->sale_price * $transactionDetail->quantity, 0, ',', '.') }}</span></td>  
                                        </tr>
                                        <?php 
                                            $subtotal +=  $transactionDetail->product->sale_price * $transactionDetail->quantity;
                                        ?>   
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="order-total">
                                            <th>Total Pesanan</th>
                                            <td><strong><span class="amount">{{ 'Rp ' . number_format((int) $subtotal, 0, ',', '.') }}</span></strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="payment-method">
                                <div class="payment-accordion">
                                    <div class="order-button-payment">
                                        <input value="Submit Pesanan" type="submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif
    <!--Checkout Area End-->
    <script>
    function copyDeleteData() {
        const checkedInput = document.getElementById('copy-address');

        const shipNameInput    = document.getElementsByName("ship_name")[0];
        const shipPhoneInput   = document.getElementsByName("ship_phone")[0];
        const shipAddressInput = document.getElementsByName("ship_address")[0];

        if (checkedInput.checked) {
            shipNameInput.value    = @json(Auth::user()->name);
            shipPhoneInput.value   = @json(Auth::user()->phone);
            shipAddressInput.value = @json(Auth::user()->address ?? '');
        } else {
            shipNameInput.value    = "";
            shipPhoneInput.value   = "";
            shipAddressInput.value = "";
        }
    }       
    </script>
@endsection