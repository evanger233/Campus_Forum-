<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'General Discussion', 'slug' => 'general', 'description' => 'General topics and discussions'],
            ['name' => 'Academic', 'slug' => 'academic', 'description' => 'Academic related discussions'],
            ['name' => 'Campus Life', 'slug' => 'campus-life', 'description' => 'Campus activities and life'],
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Tech news and discussions'],
            ['name' => 'Events', 'slug' => 'events', 'description' => 'Campus events and activities'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}