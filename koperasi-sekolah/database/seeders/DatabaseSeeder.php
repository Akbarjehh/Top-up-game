<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
	public function run(): void
	{
		User::firstOrCreate(
			['email' => 'admin@koperasi.test'],
			[
				'name' => 'Admin',
				'password' => Hash::make('admin12345'),
				'role' => 'admin',
			]
		);

		Product::factory()->create(['name' => 'Buku Tulis', 'price' => 5000, 'stock' => 100]);
		Product::factory()->create(['name' => 'Pulpen', 'price' => 3000, 'stock' => 200]);
		Product::factory()->create(['name' => 'Penggaris', 'price' => 4000, 'stock' => 150]);
	}
}
