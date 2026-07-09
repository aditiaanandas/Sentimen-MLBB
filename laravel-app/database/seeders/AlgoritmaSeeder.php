<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Algoritma;

class AlgoritmaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Algoritma::insert([
            [
                'nama'      => 'Random Forest',
                'deskripsi' => 'Ensemble learning berbasis decision tree',
                'akurasi'   => 0.847,   // ganti dengan akurasi skripsimu
                'precision' => 0.818,
                'recall'    => 0.647,
                'f1_score'  => 0.722,
            ],
            [
                'nama'      => 'K-Nearest Neighbor',
                'deskripsi' => 'Klasifikasi berbasis jarak antar data',
                'akurasi'   => 0.831,   // ganti dengan akurasi skripsimu
                'precision' => 0.779,
                'recall'    => 0.631,
                'f1_score'  => 0.6974,
            ],
        ]);
    }
}
