<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('gurus')->insert([
            [
                'nama' => 'Dewi Lestari',
                'nip' => '198506150001',
                'mapel' => 'Bahasa Indonesia',
                'alamat' => 'Jl. Anggrek No. 10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Tambahkan data lainnya jika perlu
        ]);
    }
}
$this->call([
    GuruSeeder::class,
]);

