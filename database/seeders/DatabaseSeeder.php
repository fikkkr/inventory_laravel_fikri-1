<?php

namespace Database\Seeders;

use App\Models\barang;
use App\Models\jenis;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        barang::create([
            'nama_barang' => 'Laptop',
            'stok' => 10,
            'harga' => 15000000,
            'id_jenis' => 1
        ]);
            barang::create([
                'nama_barang' => 'Smartphone',
                'stok' => 20,
                'harga' => 5000000,
                'id_jenis' => 1
            ]);

            barang::create([
                'nama_barang' => 'Headphones',
                'harga' => 2000,
                'stok' => 15,
                'id_jenis' => 1
            ]);

            barang::create([
                'nama_barang' => 'Smartwatch',
                'harga' => 3000000,
                'stok' => 8,
                'id_jenis' => 1
            ]);
            barang::create([
                'nama_barang' => 'kursi gaming',
                'harga' => 4000000,
                'stok' => 12,
                'id_jenis' => 2
            ]);
            $this->jalan();
        }
        public function jalan(): void
    {
        jenis::create([
            'nama_jenis' => 'Elektronik'
        ]);
        jenis::create([
            'nama_jenis' => 'Furniture'
        ]);
    }
}
