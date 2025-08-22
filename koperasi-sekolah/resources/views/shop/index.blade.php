@extends('layouts.app')

@section('content')
<h1 class="h4 mb-4">Produk Koperasi</h1>
<div class="row g-3">
	@foreach($products as $product)
		<div class="col-12 col-sm-6 col-md-4 col-lg-3">
			<div class="card h-100 shadow-sm">
				<div class="card-body d-flex flex-column">
					<h5 class="card-title">{{ $product->name }}</h5>
					<p class="card-text text-muted mb-1">Stok: {{ $product->stock }}</p>
					<p class="fw-bold mb-3">Rp {{ number_format($product->price,0,',','.') }}</p>
					<form method="POST" action="{{ route('cart.add', $product) }}" class="mt-auto">
						@csrf
						<div class="input-group">
							<input type="number" name="quantity" min="1" value="1" class="form-control">
							<button class="btn btn-primary" @if($product->stock<=0) disabled @endif>Tambah</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	@endforeach
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection