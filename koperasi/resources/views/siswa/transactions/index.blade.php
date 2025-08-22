@extends('layouts.app')

@section('content')
<div class="container py-4">
	<h1 class="h4 mb-3">Transaksi</h1>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<div class="card mb-4">
		<div class="card-body">
			<form method="POST" action="{{ route('siswa.transactions.store') }}" class="row g-3">
				@csrf
				<div class="col-md-6">
					<label class="form-label">Produk</label>
					<select name="product_id" class="form-select @error('product_id') is-invalid @enderror">
						<option value="">-- Pilih Produk --</option>
						@foreach($products as $p)
						<option value="{{ $p->id }}">{{ $p->name }} (Stok: {{ $p->stock }}) - Rp {{ number_format($p->price, 0, ',', '.') }}</option>
						@endforeach
					</select>
					@error('product_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
				</div>
				<div class="col-md-4">
					<label class="form-label">Jumlah</label>
					<input type="number" min="1" name="qty" value="{{ old('qty', 1) }}" class="form-control @error('qty') is-invalid @enderror">
					@error('qty')<div class="invalid-feedback">{{ $message }}</div>@enderror
				</div>
				<div class="col-md-2 d-flex align-items-end">
					<button class="btn btn-primary w-100">Beli</button>
				</div>
			</form>
		</div>
	</div>

	<div class="card">
		<div class="card-body p-0">
			<table class="table table-striped mb-0">
				<thead>
					<tr>
						<th>Tanggal</th>
						<th>Produk</th>
						<th>Qty</th>
						<th>Total</th>
					</tr>
				</thead>
				<tbody>
					@forelse($transactions as $t)
					<tr>
						<td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
						<td>{{ $t->product->name }}</td>
						<td>{{ $t->qty }}</td>
						<td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
					</tr>
					@empty
					<tr><td colspan="4" class="text-center">Belum ada transaksi</td></tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>

	<div class="mt-3">{{ $transactions->links() }}</div>
</div>
@endsection