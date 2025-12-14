<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipeKamar;

class TipeKamarSeeder extends Seeder
{
    public function run(): void
    {
        $tipeKamars = [
         
            [
                'nama_tipe' => 'Standard',
                'kode_tipe' => 'STD',
                'deskripsi' => 'Kamar standar dengan kualitas terjamin dan harga terjangkau. Dilengkapi dengan fasilitas dasar untuk kenyamanan selama menginap.',
            ],
           
        ];

        foreach ($tipeKamars as $tipeKamar) {
            TipeKamar::create($tipeKamar);
        }
    }
}
