<?php

namespace Database\Seeders;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([CategorySeeder::class, UserSeeder::class, RolePermissionSeeder::class]);
        Post::factory(100)->recycle([
            Category::all(),
            User::all()
       ])->create();
    }
}
