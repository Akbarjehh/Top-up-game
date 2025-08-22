@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
	<h1 class="h4 m-0">Produk</h1>
	<a href="{{ route('admin.products.create') }}" class="btn btn-primary">Tambah</a>
</div>
<div class="table-responsive">
	<table class="table table-striped align-middle">
		<thead>
			<tr>
				<th>Nama</th>
				<th class="text-end">Harga</th>
				<th class="text-center">Stok</th>
				<th></th>
			</tr>
		</thead>
		<tbody>
			@foreach($products as $product)
				<tr>
					<td>{{ $product->name }}</td>
					<td class="text-end">Rp {{ number_format($product->price,0,',','.') }}</td>
					<td class="text-center">{{ $product->stock }}</td>
					<td class="text-end">
						<a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
						<form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus produk?')">Hapus</button></form>
					</td>
				</tr>
			@endforeach
		</tbody>
	</table>
</div>
{{ $products->links() }}
@endsection