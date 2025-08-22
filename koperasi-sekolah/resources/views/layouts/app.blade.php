<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Koperasi Sekolah</title>
	@vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
	<div class="container">
		<a class="navbar-brand" href="/">Koperasi</a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
		<div class="collapse navbar-collapse" id="navbarNav">
			<ul class="navbar-nav me-auto">
				<li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
				@auth
					@if(auth()->user()->role === 'admin')
						<li class="nav-item"><a class="nav-link" href="{{ route('admin.products.index') }}">Produk</a></li>
						<li class="nav-item"><a class="nav-link" href="{{ route('admin.transactions.index') }}">Transaksi</a></li>
					@else
						<li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}">Keranjang</a></li>
						<li class="nav-item"><a class="nav-link" href="{{ route('transactions.history') }}">Riwayat</a></li>
					@endif
				@endauth
			</ul>
			<ul class="navbar-nav">
				@guest
					<li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
					<li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Daftar</a></li>
				@else
					<li class="nav-item"><span class="navbar-text me-2">Halo, {{ auth()->user()->name }}</span></li>
					<li class="nav-item">
						<form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-light">Keluar</button></form>
					</li>
				@endguest
			</ul>
		</div>
	</div>
</nav>
<main class="py-4">
	<div class="container">
		@if(session('success'))
			<div class="alert alert-success">{{ session('success') }}</div>
		@endif
		@if(session('error'))
			<div class="alert alert-danger">{{ session('error') }}</div>
		@endif
		@yield('content')
	</div>
</main>
</body>
</html>