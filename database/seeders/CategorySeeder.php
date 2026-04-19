<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Category::create(['name' => ['ar' => 'إلكترونيات', 'en' => 'Electronics'], 'slug' => 'electronics']);
        \App\Models\Category::create(['name' => ['ar' => 'ملابس', 'en' => 'Clothing'], 'slug' => 'clothing']);
    }
}
