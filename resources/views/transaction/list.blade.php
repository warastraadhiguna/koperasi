@extends('layout.index')
@section('content')
    <!-- Li's Breadcrumb Area  -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="breadcrumb-content">
                <ul>
                    <li><a href="{{ url('/')}}">Home</a></li>
                    <li class="active">Data Nota</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="Shopping-cart-area pt-60 pb-60">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    @php
                        $filterValues = $filters ?? [
                            'start_date' => request('start_date'),
                            'end_date' => request('end_date'),
                            'transaction_status_id' => request('transaction_status_id'),
                        ];
                    @endphp

                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="GET" action="{{ route('transaction.all') }}">
                                <div class="row align-items-end">
                                    <div class="col-md-4 mb-3">
                                        <label for="start_date" class="form-label">Tanggal Awal</label>
                                        <input
                                            type="date"
                                            name="start_date"
                                            id="start_date"
                                            class="form-control"
                                            value="{{ $filterValues['start_date'] ?? '' }}"
                                        >
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                                        <input
                                            type="date"
                                            name="end_date"
                                            id="end_date"
                                            class="form-control"
                                            value="{{ $filterValues['end_date'] ?? '' }}"
                                        >
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="transaction_status_id" class="form-label">Status Transaksi</label>
                                        <select
                                            name="transaction_status_id"
                                            id="transaction_status_id"
                                            class="form-control"
                                        >
                                            <option value="">Semua Status</option>
                                            @foreach(($statuses ?? collect()) as $status)
                                                <option
                                                    value="{{ $status->id }}"
                                                    @selected(($filterValues['transaction_status_id'] ?? '') == $status->id)
                                                >
                                                    {{ $status->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 d-flex flex-wrap justify-content-end mt-2">
                                        <a href="{{ route('transaction.all') }}" class="btn btn-outline-secondary mr-2 mb-2">
                                            Reset
                                        </a>
                                        <button type="submit" class="btn btn-primary mb-2">
                                            Terapkan Filter
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="table-content table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="li-product-remove">No</th>
                                    <th class="li-product-thumbnail">No Nota</th>
                                    <th class="cart-product-name">Pembeli</th>
                                    <th class="cart-product-name">Tanggal Nota</th>                                    
                                    <th class="li-product-subtotal">Status</th>
                                    <th class="li-product-subtotal">*</th>                                    
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                    @php
                                        $rowNumber = ($transactions->firstItem() ?? 0) + $loop->index;
                                    @endphp
                                    <tr>
                                        <td class="li-product-name">{{ $rowNumber > 0 ? $rowNumber : $loop->iteration }}</td>
                                        <td class="li-product-name">{{ $transaction->number ?? '-' }}</td>
                                        <td class="li-product-price">
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td align="left">Nama</td>
                                                        <td>:</td>
                                                        <td align="left">{{ $transaction->shipping_name ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td align="left">No HP</td>
                                                        <td>:</td>
                                                        <td align="left">{{ $transaction->shipping_phone ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td align="left">Alamat</td>
                                                        <td>:</td>
                                                        <td align="left">{{ $transaction->shipping_address ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td align="left">Catatan</td>
                                                        <td>:</td>
                                                        <td align="left">{{ $transaction->shipping_note ?? '-' }}</td>
                                                    </tr>                
                                                </tbody>
                                            </table>
                                        </td>
                                        <td class="product-subtotal">
                                            {{ $transaction->transaction_date ? DateFormatStandar($transaction->transaction_date) : '-' }}
                                        </td>
                                        <td class="product-subtotal">{{ $transaction->status->name ?? '-' }}</td>
                                        <td class="product-subtotal">
                                            <form action="{{ route("transaction.receipt") }}" method="post">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $transaction->id }}">
                                                <button type="submit" class="btn btn-info">Cetak Nota</button>
                                            </form>    
                                        </td>                                    
                                    </tr>                  
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Tidak ada transaksi dengan filter yang dipilih.
                                        </td>
                                    </tr>
                                @endforelse                      
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Shopping Cart Area End-->

@endsection
