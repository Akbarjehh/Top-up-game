@extends('layouts.app')

@section('content')
<div class="container py-4">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h1 class="h4">Manajemen Produk</h1>
		<a href="{{ route('admin.products.create') }}" class="btn btn-primary">Tambah Produk</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<div class="card">
		<div class="card-body p-0">
			<table class="table table-striped mb-0">
				<thead>
					<tr>
						<th>Nama</th>
						<th>Harga</th>
						<th>Stok</th>
						<th class="text-end">Aksi</th>
					</tr>
				</thead>
				<tbody>
					@forelse($products as $product)
					<tr>
						<td>{{ $product->name }}</td>
						<td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
						<td>{{ $product->stock }}</td>
						<td class="text-end">
							<a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
							<form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk?')">
								@csrf
								@method('DELETE')
								<button class="btn btn-sm btn-danger">Hapus</button>
							</form>
						</td>
					</tr>
					@empty
					<tr><td colspan="4" class="text-center">Belum ada produk</td></tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>

	<div class="mt-3">{{ $products->links() }}</div>
</div>
@endsection