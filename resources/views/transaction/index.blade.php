@extends('layout.index')
@section('content')
    <!-- Li's Breadcrumb Area  -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="breadcrumb-content">
                <ul>
                    <li><a href="{{ url('/')}}">Home</a></li>
                    <li class="active">Keranjang</li>
                </ul>
            </div>
        </div>
    </div>
    <!--Shopping Cart Area Strat-->
    <?php 
        $subtotal = 0;    
    ?>
    <div class="Shopping-cart-area pt-60 pb-60">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="table-content table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="li-product-remove">Hapus</th>
                                    <th class="li-product-thumbnail">Gambar</th>
                                    <th class="cart-product-name">Nama</th>
                                    <th class="li-product-price">Harga</th>
                                    <th class="li-product-quantity">Jumlah</th>
                                    <th class="li-product-subtotal">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($activeTransaction)
                                @foreach($activeTransaction->transactionDetails as $transactionDetail)
                                    
                                <tr>
                                    <td class="li-product-remove">
                                        <form action="{{ route("transaction-detail.destroy",  $transactionDetail)}}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button  title="Remove" type="submit" class="btn btn-danger btn-sm "><i class="fa fa-close" ></i></button>      
                                        </form> 
                                    </td>
                                    <td class="li-product-thumbnail"><a href="#"><img src="{{  Storage::url(optional($transactionDetail->product->productImages->first())->image) }}" alt="Li's Product Image"></a></td>
                                    <td class="li-product-name"><a href="#">{{ $transactionDetail->product->name }}</a></td>
                                    <td class="li-product-price"><span class="amount">{{ 'Rp ' . number_format((int) $transactionDetail->product->sale_price, 0, ',', '.') }}</span></td>
                                    <td class="quantity">
                                        <div class="cart-plus-minus">
                                            <input class="cart-plus-minus-box" value="{{ $transactionDetail->quantity }}" type="text" name="transaction_detail{{ $transactionDetail->id }}">
                                            <div class="dec qtybutton"><i class="fa fa-angle-down"></i></div>
                                            <div class="inc qtybutton"><i class="fa fa-angle-up"></i></div>
                                        </div>
                                    </td>
                                    <td class="product-subtotal"><span class="amount"></span></td>
                                </tr>
                                <?php 
                                    $subtotal +=  $transactionDetail->product->sale_price * $transactionDetail->quantity;
                                ?>                                
                                @endforeach        
                                @endif                            
                            </tbody>
                        </table>
                    </div>
                    @if($activeTransaction)
                    <div class="row">
                        <div class="col-12">
                            <div class="coupon-all">
                                <div class="coupon2">
                                    <input class="button" name="update_cart" value="Update Keranjang" type="submit">
                                </div>
                            </div>
                        </div>
                    </div>                        
                    <div class="row">
                        <div class="col-md-5 ml-auto">
                            <div class="cart-page-total">
                                <h2>TOTAL TRANSAKSI</h2>
                                <ul>
                                    {{-- <li>Subtotal <span>$130.00</span></li> --}}
                                    <li>Total <span>{{ 'Rp ' . number_format((int) $subtotal, 0, ',', '.') }}</span></li>
                                </ul>
                                <a href="{{ route("order-list") }}">PESAN SEKARANG</a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!--Shopping Cart Area End-->
<script>

document.addEventListener('DOMContentLoaded', function () {
    const table = document.querySelector('.table'); // tabel cart kamu
    const totalSpan = document.querySelector('.cart-page-total li:last-child span'); // span "Total"
    const updateBtn = document.querySelector('input[name="update_cart"]');
    window.csrfToken = '{{ csrf_token() }}';
    function parseNumber(text) {
        if (!text) return 0;
        const digits = text.toString().replace(/[^0-9]/g, '');
        return digits ? parseInt(digits, 10) : 0;
    }

    function formatRupiah(n) {
        return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function getUnitPrice(row) {
        const priceEl = row.querySelector('.li-product-price .amount');
        return parseNumber(priceEl?.textContent);
    }

    function updateRow(row) {
        const qtyInput = row.querySelector('.cart-plus-minus-box');
        const subtotalEl = row.querySelector('.product-subtotal .amount');
        let qty = parseInt(qtyInput.value || '1', 10);
        if (!Number.isFinite(qty) || qty < 1) qty = 1;
        qtyInput.value = qty;

        const unitPrice = getUnitPrice(row);
        const subtotal = unitPrice * qty;

        if (subtotalEl) {
            subtotalEl.textContent = formatRupiah(subtotal);
        }
        updateTotal();
    }

    function updateTotal() {
        let total = 0;
        table.querySelectorAll('tbody tr').forEach(row => {
            const qtyInput = row.querySelector('.cart-plus-minus-box');
            const qty = Math.max(1, parseInt(qtyInput.value || '1', 10) || 1);
            total += getUnitPrice(row) * qty;
        });
        if (totalSpan) {
            totalSpan.textContent = formatRupiah(total);
        }
    }

    // Inisialisasi subtotal & total saat halaman load
    table.querySelectorAll('tbody tr').forEach(updateRow);

    // Klik tombol +/-
    table.addEventListener('click', function (e) {
        const btn = e.target.closest('.qtybutton');
        if (!btn) return;
        const row = btn.closest('tr');
        const input = row.querySelector('.cart-plus-minus-box');
        let val = parseInt(input.value || '1', 10) || 1;

        // if (btn.classList.contains('inc')) val += 1;
        // if (btn.classList.contains('dec')) val = Math.max(1, val - 1);

        input.value = val;
        updateRow(row);
    });

    // Ketik manual di qty
    table.addEventListener('input', function (e) {
        if (!e.target.classList.contains('cart-plus-minus-box')) return;
        // hanya angka
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
        const row = e.target.closest('tr');
        updateRow(row);
    });

    updateBtn.addEventListener('click', async function (e) {
        e.preventDefault();
        const items = {};
        document.querySelectorAll('.cart-plus-minus-box').forEach(inp => {
            const name = inp.getAttribute('name') || '';
            const m = name.match(/^transaction_detail(\d+)$/);
            if (!m) return;
            const id = parseInt(m[1], 10);
            let qty = parseInt(inp.value || '1', 10);
            if (!Number.isFinite(qty) || qty < 1) qty = 1;
            items[id] = qty;
        });
        
        try {
                const res = await fetch('{{ route('transaction-update') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken,
                },
                body: JSON.stringify({ items }),
                credentials: 'same-origin',
            });

            if (!res.ok) {
                const err = await res.json().catch(() => ({}));
                alert(err.message || 'Gagal meng-update keranjang.');
                return;
            }

            const data = await res.json();

            // Update subtotal per baris dari server (lebih akurat)
            if (data.items) {
                Object.keys(data.items).forEach(id => {
                    const input = document.querySelector(`input[name="transaction_detail${id}"]`);
                    const row = input?.closest('tr');
                    const subtotalEl = row?.querySelector('.product-subtotal .amount');
                    if (subtotalEl) subtotalEl.textContent = formatRupiah(data.items[id]);
                });
            }

            // Update total dari server
            if (typeof data.total === 'number') {
                totalSpan.textContent = formatRupiah(data.total);
            }

            // (Opsional) Tampilkan notifikasi ringan
            alert('Keranjang berhasil diperbarui');

        } catch (error) {
            console.error(error);
            alert('Terjadi kesalahan jaringan.');
        }

    });
});
</script>
@endsection