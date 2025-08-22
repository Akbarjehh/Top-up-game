@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Transaksi</h1>
<div class="table-responsive">
	<table class="table table-striped align-middle">
		<thead>
			<tr>
				<th>ID</th>
				<th>Tanggal</th>
				<th>Pengguna</th>
				<th>Status</th>
				<th class="text-end">Total</th>
			</tr>
		</thead>
		<tbody>
			@foreach($transactions as $trx)
				<tr>
					<td>#{{ $trx->id }}</td>
					<td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
					<td>{{ $trx->user->name }}</td>
					<td><span class="badge bg-success">{{ strtoupper($trx->status) }}</span></td>
					<td class="text-end">Rp {{ number_format($trx->total_amount,0,',','.') }}</td>
				</tr>
			@endforeach
		</tbody>
	</table>
</div>
{{ $transactions->links() }}
@endsection