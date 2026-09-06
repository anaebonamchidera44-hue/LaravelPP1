<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Blog::factory(10)->create();
        Product::factory(15)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        
        //     'email' => 'test@example.com',
        // ]);
        // $this->call(UserSeeder::class);
    }
}
