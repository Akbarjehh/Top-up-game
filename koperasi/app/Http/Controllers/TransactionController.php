<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
	public function index()
	{
		$products = Product::orderBy('name')->get();
		$transactions = Transaction::with(['product'])->where('user_id', auth()->id())->latest()->paginate(10);
		return view('siswa.transactions.index', compact('products', 'transactions'));
	}

	public function store(Request $request)
	{
		$data = $request->validate([
			'product_id' => ['required','exists:products,id'],
			'qty' => ['required','integer','min:1'],
		]);

		DB::transaction(function () use ($data) {
			$product = Product::lockForUpdate()->findOrFail($data['product_id']);
			if ($product->stock < $data['qty']) {
				abort(422, 'Stok tidak mencukupi');
			}
			$product->decrement('stock', $data['qty']);
			Transaction::create([
				'user_id' => auth()->id(),
				'product_id' => $product->id,
				'qty' => $data['qty'],
				'total' => $product->price * $data['qty'],
			]);
		});

		return redirect()->route('siswa.transactions.index')->with('success', 'Transaksi berhasil');
	}
}
