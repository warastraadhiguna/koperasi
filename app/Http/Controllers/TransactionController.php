<?php

namespace App\Http\Controllers;

use App\Enums\TransactionStatusEnum;
use App\Http\Requests\CheckoutAddressRequest;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class TransactionController extends Controller
{
    public function index()
    {
        return view('transaction.index');
    }

    public function store(CheckoutAddressRequest $request)
    {
        $user = $request->user();
        $transaction = Transaction::with("transactionDetails", "transactionDetails.product", "transactionDetails.product.productImages")->where([["user_id",  $user->id ], ["transaction_status_id", TransactionStatusEnum::Order->value]])->first();

        $shippingName    =  $request->string('ship_name')->toString();
        $shippingPhone   =  $request->string('ship_phone')->toString();
        $shippingAddress =  $request->string('ship_address')->toString();

        // Sanitasi ringan (potong & strip tags)
        $clean = fn (string $v, int $max) => trim(Str::limit(strip_tags($v), $max, ''));

        $transaction->fill([
            'shipping_name'    => $clean($shippingName, 200),
            'shipping_phone'   => $clean($shippingPhone, 20),
            'shipping_address' => $clean($shippingAddress, 2000),
            'shipping_note'    => $clean($request->string('note')->toString(), 2000),
            'transaction_date' => Carbon::now(),
            'number' => Carbon::now()->format("YmdHis"),
            'transaction_status_id' => TransactionStatusEnum::Process->value
        ])->save();

        if (class_exists(Alert::class)) {
            Alert::success('Sukses', 'Alamat pengiriman diperbarui.');
        }

        return back()->with('success', 'Alamat pengiriman diperbarui.');
    }

    public function showAll(Request $request)
    {
        $query = Transaction::query()
            ->with('status')
            ->where('user_id', Auth::id())
            ->where('transaction_status_id', '>', 1);

        $statusId = $request->input('transaction_status_id');
        if ($statusId !== null && $statusId !== '') {
            $query->where('transaction_status_id', (int) $statusId);
        }

        $startDateInput = $request->input('start_date') ?? Carbon::now()->format("Y-m-d");
        try {
            $startDate = Carbon::parse($startDateInput)->startOfDay();
            $query->where('transaction_date', '>=', $startDate);
        } catch (\Throwable $th) {
            // ignore invalid date input
        }

        $endDateInput = $request->input('end_date') ?? Carbon::now()->format("Y-m-d");
        try {
            $endDate = Carbon::parse($endDateInput)->endOfDay();
            $query->where('transaction_date', '<=', $endDate);
        } catch (\Throwable $th) {
            // ignore invalid date input
        }

        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('transaction.list', [
            'transactions' => $transactions,
            'statuses' => TransactionStatus::query()
                ->where('id', '>', 1)
                ->orderBy('name')
                ->get(),
            'filters' => [
                'start_date' => $startDateInput,
                'end_date' => $endDateInput,
                'transaction_status_id' => $statusId,
            ],
        ]);
    }

    public function printReceipt(Request $request)
    {
        $transaction = Transaction::with("status", "transactionDetails")
            ->where([["user_id", Auth::id()], ["transaction_status_id", ">" , 1]])
            ->find($request->id);
        $data = [
            'title' => 'Jurnal Umum',
            'transaction' => $transaction
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadview('transaction.receipt', $data);
        return $pdf->download('nota-' . $transaction->number);
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }

    public function order()
    {
        return view('transaction.order');
    }

    public function transactionUpdate(Request $request)
    {
        $data = $request->validate([
            'items'   => ['required', 'array'],
            'items.*' => ['required', 'integer', 'min:1'],
        ]);
        $transaction = Transaction::query()
            ->where('user_id', $request->user()->id)
            ->where('transaction_status_id', TransactionStatusEnum::Order->value) // ganti sesuai punyamu: 'pending' / 'cart' / dll
            ->with(['transactionDetails.product'])  // untuk hitung subtotal
            ->firstOrFail();

        // Update hanya detail yang termasuk di items
        $detailIds = array_keys($data['items']);
        $details   = $transaction->transactionDetails
            ->whereIn('id', $detailIds);

        foreach ($details as $detail) {
            $detail->update(
                [
                    'quantity' => (int) $data['items'][$detail->id],
                    'price' =>  $detail->product->sale_price
                ]
            );
        }

        // Hitung ulang subtotal & total
        $itemsResponse = [];
        $total = 0;

        // reload product relation setelah update (kalau perlu)
        $transaction->loadMissing('transactionDetails.product');

        foreach ($transaction->transactionDetails as $detail) {
            $price    = (int) ($detail->product->sale_price ?? 0);
            $subtotal = $price * (int) $detail->quantity;
            $itemsResponse[$detail->id] = $subtotal;
            $total += $subtotal;
        }

        return response()->json([
            'status' => 'ok',
            'items'  => $itemsResponse, // [detailId => subtotal]
            'total'  => $total,
        ]);
    }
}
