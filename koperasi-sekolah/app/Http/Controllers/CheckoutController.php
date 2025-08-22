<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(): RedirectResponse
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang kosong');
        }

        DB::transaction(function () use ($cart) {
            $total = collect($cart)->sum(fn($item) => $item['quantity'] * $item['unit_price']);
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'total_amount' => $total,
                'status' => 'paid',
            ]);

            foreach ($cart as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                if ($product->stock < $item['quantity']) {
                    abort(422, 'Stok tidak cukup untuk '.$product->name);
                }
                $product->decrement('stock', $item['quantity']);
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['quantity'] * $item['unit_price'],
                ]);
            }
        });

        session()->forget('cart');
        return redirect()->route('transactions.history')->with('success', 'Transaksi berhasil');
    }
}
