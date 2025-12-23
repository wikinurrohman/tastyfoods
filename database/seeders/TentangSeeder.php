<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TentangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        \App\Models\Tentang::create([
            'visi' => 'Visi default ...',
            'misi' => 'Misi default ...',
            'photo' => null,
        ]);
    }

}
