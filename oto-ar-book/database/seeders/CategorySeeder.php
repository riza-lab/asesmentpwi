<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name_category' => 'Mesin & Performa',     'desc_category' => 'Buku AR seputar mesin, pembakaran, dan performa kendaraan'],
            ['name_category' => 'Kelistrikan & EV',     'desc_category' => 'Buku AR seputar sistem kelistrikan, baterai, dan mobil listrik'],
            ['name_category' => 'Sasis & Keselamatan',  'desc_category' => 'Buku AR seputar rem, suspensi, dan fitur keselamatan'],
        ];

        foreach ($data as $row) {
            Category::create($row);
        }
    }
}
