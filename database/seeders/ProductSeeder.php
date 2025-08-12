<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            ['name' => 'Pensil', 'price' => 2000],
            ['name' => 'Buku', 'price' => 5000],
            ['name' => 'Penghapus', 'price' => 1500],
        ]);
    }
}
