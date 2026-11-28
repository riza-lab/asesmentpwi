<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name_product' => 'AR Mesin 4 Tak',    'stock_product' => 25, 'price_product' => 85000, 'desc_product' => 'Model 3D siklus 4 tak: isap, kompresi, usaha, buang'],
            ['name_product' => 'AR Sistem Rem',     'stock_product' => 40, 'price_product' => 69000, 'desc_product' => 'Animasi AR cara kerja rem cakram dan rem tromol'],
            ['name_product' => 'AR Kelistrikan',    'stock_product' => 33, 'price_product' => 75000, 'desc_product' => 'Visualisasi AR rangkaian kelistrikan dan aki'],
            ['name_product' => 'AR Transmisi',      'stock_product' => 28, 'price_product' => 79000, 'desc_product' => 'Pindai halaman untuk melihat gigi transmisi 3D'],
            ['name_product' => 'AR Mobil Listrik',  'stock_product' => 36, 'price_product' => 95000, 'desc_product' => 'Bedah AR baterai, inverter, dan motor listrik'],
        ];

        foreach ($data as $row) {
            Product::create($row);
        }
    }
}
