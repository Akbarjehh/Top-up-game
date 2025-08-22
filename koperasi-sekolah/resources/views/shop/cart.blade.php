@extends('layouts.app')

@section('content')
<h1 class="h4 mb-4">Keranjang</h1>
@if(empty($cart))
	<div class="alert alert-info">Keranjang kosong.</div>
@else
	<div class="table-responsive">
		<table class="table table-bordered align-middle">
			<thead class="table-light">
				<tr>
					<th>Produk</th>
					<th class="text-end">Harga</th>
					<th class="text-center">Jumlah</th>
					<th class="text-end">Subtotal</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				@foreach($cart as $item)
					<tr>
						<td>{{ $item['name'] }}</td>
						<td class="text-end">Rp {{ number_format($item['unit_price'],0,',','.') }}</td>
						<td class="text-center">{{ $item['quantity'] }}</td>
						<td class="text-end">Rp {{ number_format($item['quantity'] * $item['unit_price'],0,',','.') }}</td>
						<td class="text-end">
							<form method="POST" action="{{ route('cart.remove', $item['product_id']) }}">@csrf<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
						</td>
					</tr>
				@endforeach
			</tbody>
			<tfoot>
				<tr>
					<th colspan="3" class="text-end">Total</th>
					<th class="text-end">Rp {{ number_format($total,0,',','.') }}</th>
					<th></th>
				</tr>
			</tfoot>
		</table>
	</div>
	<form method="POST" action="{{ route('checkout.store') }}">@csrf<button class="btn btn-success">Bayar</button></form>
@endif
@endsection