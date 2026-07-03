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
    public function run(): void
    {
        collect(['Electronics', 'Clothing', 'Groceries', 'Books', 'Toys'])
            ->each(
                function (string $name) {
                    Category::firstOrCreate(['name' => $name]);
                }
            );
    }
}
