@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Tambah Produk</h1>
<form method="POST" action="{{ route('admin.products.store') }}" class="card card-body shadow-sm">
	@csrf
	<div class="row g-3">
		<div class="col-md-6">
			<label class="form-label">Nama</label>
			<input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
			@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
		</div>
		<div class="col-md-3">
			<label class="form-label">Harga</label>
			<input type="number" name="price" value="{{ old('price') }}" class="form-control @error('price') is-invalid @enderror" required>
			@error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
		</div>
		<div class="col-md-3">
			<label class="form-label">Stok</label>
			<input type="number" name="stock" value="{{ old('stock', 0) }}" class="form-control @error('stock') is-invalid @enderror" required>
			@error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
		</div>
		<div class="col-12">
			<label class="form-label">Deskripsi</label>
			<textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
		</div>
		<div class="col-12">
			<button class="btn btn-primary">Simpan</button>
			<a href="{{ route('admin.products.index') }}" class="btn btn-link">Batal</a>
		</div>
	</div>
</form>
@endsection