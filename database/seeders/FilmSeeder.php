<?php

namespace Database\Seeders;

use App\Models\film;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          film::factory()->count(50)->create();
    }
}
