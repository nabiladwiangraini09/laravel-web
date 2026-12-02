<?php

namespace Database\Seeders;

use App\Models\Lecturer;
use Illuminate\Database\Seeder;


class LecturerSeeder extends Seeder
{
    public function run(): void
    {
        // Generate 100 data palsu
        Lecturer::factory()->count(100)->create();
    }
}