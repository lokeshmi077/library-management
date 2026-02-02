<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $categories = ['Fiction', 'Science', 'History', 'Technology'];

        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }
    }
}
