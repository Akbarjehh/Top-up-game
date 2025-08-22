@extends('layouts.app')

@section('content')
<div class="container py-4">
	<h1 class="h4 mb-3">Edit Produk</h1>
	<div class="card">
		<div class="card-body">
			<form method="POST" action="{{ route('admin.products.update', $product) }}">
				@csrf
				@method('PUT')
				<div class="mb-3">
					<label class="form-label">Nama</label>
					<input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror">
					@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
				</div>
				<div class="mb-3">
					<label class="form-label">Harga (Rp)</label>
					<input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror">
					@error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
				</div>
				<div class="mb-3">
					<label class="form-label">Stok</label>
					<input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control @error('stock') is-invalid @enderror">
					@error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
				</div>
				<a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
				<button class="btn btn-primary">Update</button>
			</form>
		</div>
	</div>
</div>
@endsection