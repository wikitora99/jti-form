<?php

namespace Database\Seeders;

use App\Models\DocumentRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Generate 100 dummy document requests using Faker
        DocumentRequest::factory()->count(100)->create();
    }
}
