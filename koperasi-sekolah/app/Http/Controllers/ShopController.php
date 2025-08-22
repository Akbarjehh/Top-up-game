<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(12);
        return view('shop.index', compact('products'));
    }

    public function history()
    {
        $transactions = Transaction::where('user_id', Auth::id())->latest()->with('items.product')->paginate(10);
        return view('shop.history', compact('transactions'));
    }
}
