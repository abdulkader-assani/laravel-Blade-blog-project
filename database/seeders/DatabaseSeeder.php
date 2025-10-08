<?php

namespace Database\Seeders;

use App\Http\Controllers\CategoryController;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserTableSeeder::class,
        ]);
        
        // User::factory(2)->create();
    }
}
