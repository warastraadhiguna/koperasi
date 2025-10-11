<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nota Pembelian</title>
    <style>
        :root {
            --border-color: #e5e7eb;
            --text-color: #1f2937;
            --muted-color: #6b7280;
            --accent-color: #2563eb;
            --background-color: #f3f4f6;
        }

        * {
            box-sizing: border-box;
        }

        @page {
            margin: 24px;
        }

        body {
            font-family: "Helvetica Neue", Arial, sans-serif;
            background: var(--background-color);
            color: var(--text-color);
            margin: 0;
            padding: 24px;
        }

        .receipt {
            max-width: 720px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 40px 40px 32px;
        }

        .receipt__header {
            width: 100%;
            margin-bottom: 28px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 20px;
        }

        .brand-name {
            font-size: 26px;
            font-weight: 700;
            margin: 0 0 4px;
        }

        .brand-meta {
            font-size: 12px;
            color: var(--muted-color);
            margin: 0;
        }

        .meta-table {
            width: 100%;
            margin-top: 16px;
            border-collapse: collapse;
            font-size: 12px;
        }

        .meta-table td {
            padding: 4px 0;
            vertical-align: top;
        }

        .meta-label {
            color: var(--muted-color);
            width: 36%;
            font-weight: 600;
        }

        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 28px;
        }

        .info-card {
            display: table-cell;
            width: 50%;
            padding-right: 16px;
            vertical-align: top;
        }

        .info-card:last-child {
            padding-right: 0;
            padding-left: 16px;
            border-left: 1px solid var(--border-color);
        }

        .info-card h4 {
            margin: 0 0 6px;
            font-size: 13px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--muted-color);
        }

        .info-card p {
            margin: 0 0 4px;
            font-size: 13px;
            line-height: 1.5;
            color: var(--text-color);
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .items-table thead th {
            text-align: left;
            background: #eef2ff;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #1d4ed8;
            padding: 10px 12px;
            border-bottom: 1px solid var(--border-color);
        }

        .items-table tbody td {
            font-size: 13px;
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
        }

        .items-table tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        .items-table td.qty,
        .items-table td.price,
        .items-table td.total {
            text-align: right;
            white-space: nowrap;
        }

        .totals {
            width: 40%;
            margin-left: auto;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 12px 16px;
        }

        .totals table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .totals td {
            padding: 6px 0;
        }

        .totals .label {
            color: var(--muted-color);
        }

        .totals .value {
            text-align: right;
            font-weight: 600;
        }

        .totals .grand-total {
            font-size: 15px;
            color: var(--accent-color);
            font-weight: 700;
            border-top: 1px solid var(--border-color);
            padding-top: 10px;
            margin-top: 6px;
        }

        .footer-note {
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid var(--border-color);
            font-size: 12px;
            color: var(--muted-color);
            line-height: 1.6;
        }

        .text-muted {
            color: var(--muted-color);
        }

        .highlight {
            color: var(--accent-color);
            font-weight: 600;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .receipt {
                border: none;
                border-radius: 0;
                padding: 0;
            }

            .info-card:last-child {
                border-left: none;
            }
        }
    </style>
</head>
<body>
    @php
        $company = \App\Models\Company::query()->first();
        $details = collect(optional($transaction)->transactionDetails ?? []);
        $formatCurrency = static fn ($value) => 'Rp ' . number_format((int) $value, 0, ',', '.');
        $subtotal = $details->sum(function ($detail) {
            $price = (int) optional($detail->product)->sale_price;
            $quantity = (int) ($detail->quantity ?? 0);
            return $price * $quantity;
        });
        $customerName = optional($transaction)->shipping_name
            ?? optional(optional($transaction)->customer)->name
            ?? optional(optional($transaction)->user)->name
            ?? '-';
        $customerPhone = optional($transaction)->shipping_phone
            ?? optional(optional($transaction)->customer)->phone
            ?? optional(optional($transaction)->user)->phone
            ?? '-';
        $customerAddress = optional($transaction)->shipping_address
            ?? optional(optional($transaction)->customer)->address
            ?? '-';
    @endphp

    <main class="receipt">
        <section class="receipt__header">
            <div class="brand-name">{{ optional($company)->application_name ?? optional($company)->name ?? 'Nota Pembelian' }}</div>
            <p class="brand-meta">{{ optional($company)->address ?? 'Alamat belum tersedia' }}</p>
            @if($company?->phone || $company?->email)
                <p class="brand-meta">
                    @if($company?->phone)
                        Telp. {{ $company->phone }}
                    @endif
                    @if($company?->phone && $company?->email)
                        &nbsp;&bull;&nbsp;
                    @endif
                    @if($company?->email)
                        {{ $company->email }}
                    @endif
                </p>
            @endif
            <table class="meta-table">
                <tr>
                    <td class="meta-label">Nomor Nota</td>
                    <td>{{ optional($transaction)->number ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Tanggal</td>
                    <td>{{ optional(optional($transaction)->transaction_date)->format('d M Y') ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Status</td>
                    <td>{{ optional(optional($transaction)->status)->name ?? '-' }}</td>
                </tr>
            </table>
        </section>

        <section class="info-section">
            <div class="info-card">
                <h4>Tujuan Pengiriman</h4>
                <p><strong>{{ $customerName }}</strong></p>
                <p>{{ $customerPhone }}</p>
                <p>{{ $customerAddress }}</p>
            </div>
            <div class="info-card">
                <h4>Catatan</h4>
                <p>{{ optional($transaction)->shipping_note ?: 'Tidak ada catatan tambahan.' }}</p>
            </div>
        </section>

        @if($details->isNotEmpty())
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th class="qty">Qty</th>
                        <th class="price">Harga</th>
                        <th class="total">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($details as $detail)
                        @php
                            $product = optional($detail)->product;
                            $unitPrice = (int) optional($product)->sale_price;
                            $quantity = (int) ($detail->quantity ?? 0);
                            $lineTotal = $unitPrice * $quantity;
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ optional($product)->name ?? 'Produk tidak tersedia' }}</strong><br>
                                <span class="text-muted">Kode: {{ optional($product)->code ?? '-' }}</span>
                            </td>
                            <td class="qty">{{ $quantity }}</td>
                            <td class="price">{{ $formatCurrency($unitPrice) }}</td>
                            <td class="total">{{ $formatCurrency($lineTotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="totals">
                <table>
                    <tr>
                        <td class="label">Subtotal</td>
                        <td class="value">{{ $formatCurrency($subtotal) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Biaya Pengiriman</td>
                        <td class="value">-</td>
                    </tr>
                    <tr>
                        <td class="label grand-total">Total Pembayaran</td>
                        <td class="value grand-total">{{ $formatCurrency($subtotal) }}</td>
                    </tr>
                </table>
            </div>
        @else
            <p class="text-muted">Tidak ada item dalam transaksi ini.</p>
        @endif

        <p class="footer-note">
            Terima kasih telah berbelanja di <span class="highlight">{{ optional($company)->name ?? 'koperasi kami' }}</span>.
            Simpan nota ini sebagai bukti transaksi resmi.
        </p>
    </main>
</body>
</html>
