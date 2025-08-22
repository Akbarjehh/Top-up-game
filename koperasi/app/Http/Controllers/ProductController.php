<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
	/**
	 * Display a listing of the resource.
	 */
	public function index()
	{
		$products = Product::latest()->paginate(10);
		return view('admin.products.index', compact('products'));
	}

	/**
	 * Show the form for creating a new resource.
	 */
	public function create()
	{
		return view('admin.products.create');
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(Request $request)
	{
		$data = $request->validate([
			'name' => ['required','string','max:255'],
			'price' => ['required','integer','min:0'],
			'stock' => ['required','integer','min:0'],
		]);

		Product::create($data);

		return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dibuat');
	}

	/**
	 * Show the form for editing the specified resource.
	 */
	public function edit(Product $product)
	{
		return view('admin.products.edit', compact('product'));
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(Request $request, Product $product)
	{
		$data = $request->validate([
			'name' => ['required','string','max:255'],
			'price' => ['required','integer','min:0'],
			'stock' => ['required','integer','min:0'],
		]);

		$product->update($data);

		return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diupdate');
	}

	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy(Product $product)
	{
		$product->delete();
		return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus');
	}
}
