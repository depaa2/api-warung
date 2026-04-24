<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['nama' => 'Nasi Goreng', 'harga' => 15000],
            ['nama' => 'Mie Goreng', 'harga' => 12000],
            ['nama' => 'Ayam Goreng', 'harga' => 18000],
            ['nama' => 'Sate Ayam', 'harga' => 25000],
            ['nama' => 'Es Teh Manis', 'harga' => 5000],
            ['nama' => 'Es Jeruk', 'harga' => 7000],
            ['nama' => 'Kopi Hitam', 'harga' => 8000],
            ['nama' => 'Bakso', 'harga' => 15000],
            ['nama' => 'Soto Ayam', 'harga' => 16000],
            ['nama' => 'Gado-gado', 'harga' => 13000],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }

        $this->command->info('Berhasil menambah ' . count($menus) . ' menu!');
    }
}