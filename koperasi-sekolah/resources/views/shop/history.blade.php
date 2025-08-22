@extends('layouts.app')

@section('content')
<h1 class="h4 mb-4">Riwayat Transaksi</h1>
@if($transactions->isEmpty())
	<div class="alert alert-info">Belum ada transaksi.</div>
@else
	<div class="table-responsive">
		<table class="table table-striped">
			<thead>
				<tr>
					<th>Tanggal</th>
					<th>Status</th>
					<th class="text-end">Total</th>
				</tr>
			</thead>
			<tbody>
				@foreach($transactions as $trx)
					<tr>
						<td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
						<td><span class="badge bg-success">{{ strtoupper($trx->status) }}</span></td>
						<td class="text-end">Rp {{ number_format($trx->total_amount,0,',','.') }}</td>
					</tr>
				@endforeach
			</tbody>
		</table>
	</div>
	{{ $transactions->links() }}
@endif
@endsection