<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account
        User::factory()->create([
            'name' => 'songchou',
            'username' => 'chou20',
            'email' => 'songchou@gmail.com',
            'password' => 'A12345678',
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Author account
        $author01 = User::factory()->create([
            'name' => 'Test Author',
            'username' => 'author01',
            'email' => 'author@gmail.com',
            'password' => 'Author1234',
            'role' => 'author',
            'email_verified_at' => now(),
        ]);

        // Author account
        $author02 = User::factory()->create([
            'name' => 'Test Author02',
            'username' => 'author02',
            'email' => 'author02@gmail.com',
            'password' => 'Author123456',
            'role' => 'author',
            'email_verified_at' => now(),
        ]);

        // Categories
        $categories = [
            'Technology',
            'Health',
            'Science',
            'Sports',
            'Politics',
            'Entertainment',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate([
                'name' => $category,
            ]);
        }

        Post::factory(20)->create([
            'user_id' => $author01->id,
        ]);

        Post::factory(30)->create([
            'user_id' => $author02->id,
        ]);
    }
}
