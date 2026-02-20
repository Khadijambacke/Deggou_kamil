<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Juz;
class JuzSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        for ($i = 1; $i <= 30; $i++) {
            Juz::create([
                'titre'      => 'Juz ' . $i,
                'audio_file' => str_pad($i, 2, '0', STR_PAD_LEFT) . '.mp3', // 01.mp3, 02.mp3...
            ]);
        }
    }
}
